<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockAdjustment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /**
     * Generate kode transaksi penjualan unik berformat JUAL-YYYYMMDD-XXXX.
     */
    public function generateSaleCode(string|Carbon|null $date = null): string
    {
        $targetDate = $date ? Carbon::parse($date) : Carbon::now();
        $datePrefix = 'JUAL-'.$targetDate->format('Ymd').'-';

        $latestSale = Sale::where('code', 'like', "{$datePrefix}%")
            ->orderByDesc('code')
            ->first();

        if (! $latestSale) {
            $nextSequence = 1;
        } else {
            $lastSequence = (int) substr($latestSale->code, -4);
            $nextSequence = $lastSequence + 1;
        }

        return $datePrefix.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Buat transaksi pembelian / penjualan barang habis pakai (bukan sewa).
     *
     * @param  array<string, mixed>  $data
     */
    public function createSale(array $data, User $actor, bool $markCompleted = false): Sale
    {
        $itemsInput = $data['items'] ?? [];
        if (empty($itemsInput)) {
            throw ValidationException::withMessages([
                'items' => 'Minimal pilih 1 barang yang ingin dibeli.',
            ]);
        }

        return DB::transaction(function () use ($data, $actor, $markCompleted, $itemsInput) {
            $aggregated = [];
            foreach ($itemsInput as $entry) {
                $itemId = (int) ($entry['item_id'] ?? 0);
                $qty = (int) ($entry['quantity'] ?? 0);
                $selectedSize = ! empty($entry['selected_size']) ? trim((string) $entry['selected_size']) : '';

                if ($itemId <= 0 || $qty <= 0) {
                    continue;
                }

                $key = $itemId.'|'.$selectedSize;
                if (! isset($aggregated[$key])) {
                    $aggregated[$key] = [
                        'item_id' => $itemId,
                        'selected_size' => $selectedSize !== '' ? $selectedSize : null,
                        'quantity' => 0,
                    ];
                }
                $aggregated[$key]['quantity'] += $qty;
            }

            if (empty($aggregated)) {
                throw ValidationException::withMessages([
                    'items' => 'Minimal pilih 1 barang dengan jumlah minimal 1 unit.',
                ]);
            }

            $totalStockNeeded = [];
            foreach ($aggregated as $row) {
                $totalStockNeeded[$row['item_id']] = ($totalStockNeeded[$row['item_id']] ?? 0) + $row['quantity'];
            }

            $lockedItems = [];
            foreach ($totalStockNeeded as $itemId => $totalQty) {
                $item = Item::whereKey($itemId)->lockForUpdate()->firstOrFail();

                if ($item->type !== 'sale') {
                    throw ValidationException::withMessages([
                        'items' => "Item '{$item->name}' hanya tersedia untuk disewa, bukan untuk dibeli.",
                    ]);
                }

                if (! $item->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Barang '{$item->name}' saat ini sedang tidak aktif.",
                    ]);
                }

                $available = max(0, (int) $item->total_stock - (int) $item->damaged_stock);
                if ($available < $totalQty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok '{$item->name}' tidak mencukupi (tersedia {$available} unit, diminta {$totalQty} unit).",
                    ]);
                }

                $lockedItems[$itemId] = $item;
            }

            $totalAmount = 0;
            $preparedItems = [];

            foreach ($aggregated as $entry) {
                $item = $lockedItems[$entry['item_id']];
                $qty = $entry['quantity'];
                $unitPrice = (float) $item->daily_price;
                $subtotal = $unitPrice * $qty;
                $totalAmount += $subtotal;

                $preparedItems[] = [
                    'item' => $item,
                    'selected_size' => $entry['selected_size'],
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $code = $this->generateSaleCode();

            $sale = Sale::create([
                'code' => $code,
                'customer_id' => $data['customer_id'] ?? null,
                'buyer_name' => $data['buyer_name'],
                'buyer_phone' => $data['buyer_phone'] ?? null,
                'created_by' => $actor->id,
                'total_amount' => $totalAmount,
                'payment_method' => $data['payment_method'] ?? 'tunai',
                'status' => $markCompleted ? 'selesai' : 'menunggu_konfirmasi',
                'notes' => $data['notes'] ?? null,
                'paid_at' => $markCompleted ? now() : null,
            ]);

            foreach ($preparedItems as $row) {
                /** @var Item $item */
                $item = $row['item'];

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $item->id,
                    'selected_size' => $row['selected_size'] ?? null,
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);

                $item->decrement('total_stock', $row['quantity']);

                StockAdjustment::create([
                    'item_id' => $item->id,
                    'user_id' => $actor->id,
                    'type' => 'kurang',
                    'quantity' => $row['quantity'],
                    'note' => "Penjualan barang #{$code} ({$sale->buyer_name})",
                ]);
            }

            return $sale->load(['items.item', 'customer', 'creator']);
        });
    }

    /**
     * Konfirmasi dan tandai pesanan pembelian barang sebagai selesai/lunas.
     */
    public function confirmAndCompleteSale(Sale $sale): Sale
    {
        if ($sale->status === 'dibatalkan') {
            throw ValidationException::withMessages([
                'status' => 'Transaksi penjualan yang sudah dibatalkan tidak dapat dikonfirmasi.',
            ]);
        }

        if ($sale->status !== 'selesai') {
            $sale->update([
                'status' => 'selesai',
                'paid_at' => $sale->paid_at ?? now(),
            ]);
        }

        return $sale->fresh(['items.item', 'customer', 'creator']);
    }

    /**
     * Batalkan transaksi penjualan dan kembalikan stok fisik barang.
     */
    public function cancelSale(Sale $sale, User $actor): Sale
    {
        if ($sale->status === 'dibatalkan') {
            return $sale;
        }

        return DB::transaction(function () use ($sale, $actor) {
            $sale->load('items');

            foreach ($sale->items as $saleItem) {
                $item = Item::whereKey($saleItem->item_id)->lockForUpdate()->first();
                if ($item) {
                    $item->increment('total_stock', $saleItem->quantity);

                    StockAdjustment::create([
                        'item_id' => $item->id,
                        'user_id' => $actor->id,
                        'type' => 'tambah',
                        'quantity' => $saleItem->quantity,
                        'note' => "Pembatalan penjualan #{$sale->code}",
                    ]);
                }
            }

            $sale->update([
                'status' => 'dibatalkan',
            ]);

            return $sale->fresh(['items.item', 'customer', 'creator']);
        });
    }
}
