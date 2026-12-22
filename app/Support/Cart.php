<?php

namespace App\Support;

use App\Models\Item;
use Illuminate\Support\Collection;

class Cart
{
    public const SESSION_KEY = 'sagara_cart';

    /**
     * Ambil seluruh entri mentah di session keranjang.
     *
     * @return array<string, array{item_id: int, selected_size: ?string, quantity: int}>
     */
    public static function raw(): array
    {
        $entries = session(self::SESSION_KEY, []);

        return is_array($entries) ? $entries : [];
    }

    /**
     * Hitung total jumlah unit/pcs di dalam keranjang.
     */
    public static function count(): int
    {
        return (int) collect(self::raw())->sum('quantity');
    }

    /**
     * Buat kunci unik baris keranjang berdasarkan item_id dan ukuran.
     */
    public static function makeKey(int $itemId, ?string $selectedSize = null): string
    {
        $size = trim((string) $selectedSize);

        return $itemId.'|'.$size;
    }

    /**
     * Tambahkan item ke keranjang.
     */
    public static function add(Item $item, ?string $selectedSize = null, int $quantity = 1): void
    {
        $cart = self::raw();
        $cleanSize = trim((string) $selectedSize);

        if ($cleanSize === '' && count($item->available_sizes) > 0) {
            $cleanSize = $item->available_sizes[0];
        }

        $key = self::makeKey($item->id, $cleanSize);
        $currentQty = (int) ($cart[$key]['quantity'] ?? 0);
        $newQty = max(1, $currentQty + max(1, $quantity));

        $cart[$key] = [
            'item_id' => $item->id,
            'selected_size' => $cleanSize !== '' ? $cleanSize : null,
            'quantity' => $newQty,
        ];

        session([self::SESSION_KEY => $cart]);
    }

    /**
     * Perbarui jumlah atau ukuran pada baris keranjang tertentu.
     */
    public static function update(string $key, int $quantity, ?string $selectedSize = null): void
    {
        $cart = self::raw();
        if (! isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
            session([self::SESSION_KEY => $cart]);

            return;
        }

        $entry = $cart[$key];
        $newSize = $selectedSize !== null ? (trim($selectedSize) !== '' ? trim($selectedSize) : null) : $entry['selected_size'];
        $newKey = self::makeKey((int) $entry['item_id'], $newSize);

        unset($cart[$key]);
        $existingQty = isset($cart[$newKey]) ? (int) $cart[$newKey]['quantity'] : 0;

        $cart[$newKey] = [
            'item_id' => (int) $entry['item_id'],
            'selected_size' => $newSize,
            'quantity' => $newKey !== $key ? ($existingQty + $quantity) : $quantity,
        ];

        session([self::SESSION_KEY => $cart]);
    }

    /**
     * Hapus satu baris item dari keranjang.
     */
    public static function remove(string $key): void
    {
        $cart = self::raw();
        unset($cart[$key]);
        session([self::SESSION_KEY => $cart]);
    }

    /**
     * Kosongkan seluruh isi keranjang.
     */
    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Ambil isi keranjang lengkap beserta model Item terhidrasi, terpisah antara sewa & beli.
     *
     * @return array{rent_items: Collection<int, array<string, mixed>>, sale_items: Collection<int, array<string, mixed>>}
     */
    public static function detailed(): array
    {
        $raw = self::raw();
        if (empty($raw)) {
            return [
                'rent_items' => collect(),
                'sale_items' => collect(),
            ];
        }

        $itemIds = collect($raw)->pluck('item_id')->unique()->values();
        $itemsMap = Item::with('category')
            ->whereIn('id', $itemIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $rentItems = collect();
        $saleItems = collect();

        foreach ($raw as $key => $entry) {
            $item = $itemsMap->get((int) ($entry['item_id'] ?? 0));
            if (! $item) {
                continue;
            }

            $row = [
                'key' => $key,
                'item' => $item,
                'item_id' => $item->id,
                'selected_size' => $entry['selected_size'] ?? null,
                'quantity' => max(1, (int) ($entry['quantity'] ?? 1)),
                'unit_price' => (float) $item->daily_price,
            ];

            if ($item->isForSale()) {
                $saleItems->push($row);
            } else {
                $rentItems->push($row);
            }
        }

        return [
            'rent_items' => $rentItems,
            'sale_items' => $saleItems,
        ];
    }
}
