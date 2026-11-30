<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\RentalStatusLog;
use App\Models\Setting;
use App\Models\StockAdjustment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    /**
     * Hitung denda keterlambatan pengembalian alat (Bagian 6.3).
     *
     * Denda keterlambatan = SUM(harga_per_hari x qty) x hari_terlambat x faktor_denda
     */
    public function calculateLateFee(Rental $rental, Carbon $returnTime): array
    {
        $endDate = Carbon::parse($rental->end_date)->endOfDay();
        $returnDate = $returnTime->copy()->startOfDay();

        $daysLate = 0;
        if ($returnDate->gt(Carbon::parse($rental->end_date)->startOfDay())) {
            $daysLate = (int) Carbon::parse($rental->end_date)->startOfDay()->diffInDays($returnDate);
        }

        $multiplier = (float) Setting::get('late_fee_multiplier', '1');

        // Total tarif sewa harian seluruh barang
        $dailyRentalRate = 0;
        foreach ($rental->items as $ri) {
            $dailyRentalRate += ((float) $ri->daily_price * (int) $ri->quantity);
        }

        $lateFee = $daysLate > 0 ? ($dailyRentalRate * $daysLate * $multiplier) : 0;

        return [
            'days_late' => $daysLate,
            'multiplier' => $multiplier,
            'daily_rate' => $dailyRentalRate,
            'late_fee' => (float) $lateFee,
        ];
    }

    /**
     * Hitung denda kerusakan / kehilangan untuk suatu item alat (Bagian 6.3).
     *
     * - Rusak Ringan: 25% x replacement_value
     * - Rusak Berat: 75% x replacement_value
     * - Hilang: 100% x replacement_value
     */
    public function calculateDamageFee(Item $item, string $condition, int $quantity): float
    {
        if ($quantity <= 0 || $condition === 'baik') {
            return 0.0;
        }

        $lightPercent = (float) Setting::get('damage_light_percent', '25');
        $heavyPercent = (float) Setting::get('damage_heavy_percent', '75');
        $lostPercent = (float) Setting::get('lost_percent', '100');

        $replacementValue = (float) $item->replacement_value;

        $ratePercent = match ($condition) {
            'rusak_ringan' => $lightPercent,
            'rusak_berat' => $heavyPercent,
            'hilang' => $lostPercent,
            default => 0.0,
        };

        return ($ratePercent / 100) * $replacementValue * $quantity;
    }

    /**
     * Proses pengembalian barang sewa, pembaruan stok fisik & pencatatan denda (Bagian 6.3 & 6.4).
     */
    public function processReturn(Rental $rental, array $returnItemsData, User $processor, array $paymentData = []): Rental
    {
        if ($rental->status !== 'dipinjam') {
            throw ValidationException::withMessages([
                'status' => "Pengembalian hanya dapat diproses untuk transaksi yang berstatus 'dipinjam' (status saat ini: '{$rental->status}').",
            ]);
        }

        return DB::transaction(function () use ($rental, $returnItemsData, $processor, $paymentData) {
            $returnTime = Carbon::now();
            $lateFeeInfo = $this->calculateLateFee($rental, $returnTime);
            $totalDamageFee = 0.0;

            // Proses setiap item alat yang dikembalikan
            foreach ($rental->items as $rentalItem) {
                $itemId = $rentalItem->item_id;
                $itemInput = $returnItemsData[$itemId] ?? null;

                $condition = $itemInput['condition'] ?? 'baik';
                $returnedQty = (int) ($itemInput['returned_quantity'] ?? $rentalItem->quantity);

                // Hitung denda kerusakan jika ada
                $itemDamageFee = $this->calculateDamageFee($rentalItem->item, $condition, $returnedQty);
                $totalDamageFee += $itemDamageFee;

                // Perbarui record RentalItem
                $rentalItem->return_condition = $condition;
                $rentalItem->returned_quantity = $returnedQty;
                $rentalItem->damage_fee = $itemDamageFee;
                $rentalItem->save();

                // Efek status barang pada stok fisik (Bagian 6.4)
                $itemModel = Item::lockForUpdate()->find($itemId);
                if ($itemModel) {
                    if ($condition === 'rusak_ringan' || $condition === 'rusak_berat') {
                        // Masuk ke stok rusak / daftar perbaikan
                        $itemModel->damaged_stock += $returnedQty;
                        $itemModel->save();
                    } elseif ($condition === 'hilang') {
                        // Hilang: stok fisik total dikurangi
                        $itemModel->total_stock = max(0, $itemModel->total_stock - $returnedQty);
                        $itemModel->save();

                        // Catat log stok afkir/hilang
                        StockAdjustment::create([
                            'item_id' => $itemModel->id,
                            'user_id' => $processor->id,
                            'type' => 'afkir',
                            'quantity' => $returnedQty,
                            'note' => "Kehilangan pada transaksi {$rental->code}",
                        ]);
                    }
                }
            }

            // Perbarui data utama Rental
            $rental->returned_at = $returnTime;
            $rental->late_fee = $lateFeeInfo['late_fee'];
            $rental->damage_fee = $totalDamageFee;
            $rental->status = 'dikembalikan';
            $rental->save();

            // Catat log alur status
            RentalStatusLog::create([
                'rental_id' => $rental->id,
                'user_id' => $processor->id,
                'from_status' => 'dipinjam',
                'to_status' => 'dikembalikan',
            ]);

            // Hitung total tagihan akhir & penyesuaian pembayaran
            $totalBill = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;
            $balanceDue = $totalBill - (float) $rental->paid_amount;

            // Jika ada pembayaran pelunasan / denda yang dibayarkan saat pengembalian
            $settlementAmount = (float) ($paymentData['settlement_amount'] ?? 0);
            if ($settlementAmount > 0) {
                $method = $paymentData['method'] ?? 'tunai';
                $paymentType = ($lateFeeInfo['late_fee'] > 0 || $totalDamageFee > 0) ? 'denda' : 'pelunasan';

                Payment::create([
                    'rental_id' => $rental->id,
                    'amount' => $settlementAmount,
                    'type' => $paymentType,
                    'method' => $method,
                    'paid_at' => $returnTime,
                ]);

                $rental->paid_amount = (float) $rental->paid_amount + $settlementAmount;
                $rental->save();
            }

            // Jika ada deposit yang dikembalikan kepada penyewa
            $refundDepositAmount = (float) ($paymentData['refund_deposit_amount'] ?? 0);
            if ($refundDepositAmount > 0) {
                $method = $paymentData['method'] ?? 'tunai';

                Payment::create([
                    'rental_id' => $rental->id,
                    'amount' => $refundDepositAmount,
                    'type' => 'pengembalian_deposit',
                    'method' => $method,
                    'paid_at' => $returnTime,
                ]);

                $rental->deposit = max(0, (float) $rental->deposit - $refundDepositAmount);
                $rental->save();
            }

            return $rental->fresh(['customer', 'items.item', 'payments', 'statusLogs']);
        });
    }
}
