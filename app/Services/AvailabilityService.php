<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    /**
     * Hitung ketersediaan stok fisik alat pada rentang tanggal tertentu (Bagian 6.2).
     *
     * Formula:
     * tersedia(X) = stok_total(X) - stok_rusak_atau_hilang(X) - SUM(qty) rental berstatus [dikonfirmasi, dipinjam]
     *               yang rentang tanggalnya beririsan dengan [mulai, selesai]
     *
     * Irisan tanggal: mulai_A <= selesai_B AND selesai_A >= mulai_B
     */
    public function getAvailableStock(Item|int $item, string|Carbon $startDate, string|Carbon $endDate, ?int $excludeRentalId = null): int
    {
        $itemModel = $item instanceof Item ? $item : Item::findOrFail($item);

        $start = Carbon::parse($startDate)->format('Y-m-d');
        $end = Carbon::parse($endDate)->format('Y-m-d');

        // Hitung kuantitas alat yang sedang diblokir oleh transaksi sewa aktif
        $blockedStock = (int) DB::table('rental_items')
            ->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
            ->where('rental_items.item_id', $itemModel->id)
            ->whereIn('rentals.status', ['dikonfirmasi', 'dipinjam'])
            ->where('rentals.start_date', '<=', $end)
            ->where('rentals.end_date', '>=', $start)
            ->when($excludeRentalId, function ($query, $excludeRentalId) {
                return $query->where('rentals.id', '!=', $excludeRentalId);
            })
            ->sum('rental_items.quantity');

        // Ketersediaan alat (stok total - unit rusak/dalam perbaikan - unit diblokir sewa)
        $available = (int) $itemModel->total_stock - (int) $itemModel->damaged_stock - $blockedStock;

        return max(0, $available);
    }

    /**
     * Memeriksa ketersediaan sejumlah item alat untuk formulir pemesanan/booking.
     *
     * @param  array  $itemsWithQty  [['item_id' => 1, 'quantity' => 2], ...]
     * @return array ['is_available' => bool, 'errors' => array, 'details' => array]
     */
    public function checkAvailability(array $itemsWithQty, string|Carbon $startDate, string|Carbon $endDate, ?int $excludeRentalId = null): array
    {
        $isAvailable = true;
        $errors = [];
        $details = [];

        foreach ($itemsWithQty as $entry) {
            $itemId = $entry['item_id'] ?? null;
            $requestedQty = (int) ($entry['quantity'] ?? 0);

            if (! $itemId || $requestedQty <= 0) {
                continue;
            }

            $item = Item::find($itemId);
            if (! $item) {
                $isAvailable = false;
                $errors[] = "Alat dengan ID #{$itemId} tidak ditemukan.";

                continue;
            }

            $availableQty = $this->getAvailableStock($item, $startDate, $endDate, $excludeRentalId);

            $details[$itemId] = [
                'item_id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'requested_qty' => $requestedQty,
                'available_qty' => $availableQty,
                'is_sufficient' => $availableQty >= $requestedQty,
            ];

            if ($requestedQty > $availableQty) {
                $isAvailable = false;
                $errors[] = "Stok alat '{$item->name}' ({$item->code}) tidak mencukupi untuk rentang tanggal tersebut. Tersedia: {$availableQty} unit, diminta: {$requestedQty} unit.";
            }
        }

        return [
            'is_available' => $isAvailable,
            'errors' => $errors,
            'details' => $details,
        ];
    }
}
