<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockAdjustment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    /**
     * Tampilkan halaman penyesuaian stok dan riwayat pergerakan stok suatu alat.
     */
    public function index(Item $item): View
    {
        $item->load(['category', 'stockAdjustments.user']);

        $adjustments = $item->stockAdjustments()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('items.stock', compact('item', 'adjustments'));
    }

    /**
     * Simpan penyesuaian stok baru dengan validasi integritas stok.
     */
    public function store(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:tambah,kurang,afkir,perbaikan_selesai'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'type.required' => 'Jenis penyesuaian stok wajib dipilih.',
            'type.in' => 'Pilihan jenis penyesuaian stok tidak valid.',
            'quantity.required' => 'Jumlah penyesuaian wajib diisi.',
            'quantity.integer' => 'Jumlah penyesuaian harus berupa angka bulat.',
            'quantity.min' => 'Jumlah penyesuaian minimal 1 unit.',
            'note.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $type = $validated['type'];
        $qty = (int) $validated['quantity'];
        $note = $validated['note'] ?? null;

        DB::transaction(function () use ($item, $type, $qty, $note) {
            // Lock row item untuk memastikan konsistensi concurrency
            $freshItem = Item::lockForUpdate()->findOrFail($item->id);

            switch ($type) {
                case 'tambah':
                    // Menambah stok fisik baru
                    $freshItem->total_stock += $qty;
                    break;

                case 'kurang':
                    // Pengurangan stok inventaris
                    $minRequiredStock = $freshItem->damaged_stock + $freshItem->rented_stock;
                    if (($freshItem->total_stock - $qty) < $minRequiredStock) {
                        throw ValidationException::withMessages([
                            'quantity' => "Pengurangan stok sebanyak {$qty} unit ditolak karena stok fisik tidak mencukupi (tersisa {$freshItem->available_stock} unit tersedia, {$freshItem->rented_stock} sedang dipinjam, {$freshItem->damaged_stock} rusak).",
                        ]);
                    }
                    $freshItem->total_stock -= $qty;
                    break;

                case 'afkir':
                    // Mengafkir alat yang rusak berat/tidak layak pakai
                    if ($qty > $freshItem->damaged_stock) {
                        throw ValidationException::withMessages([
                            'quantity' => "Jumlah alat afkir ({$qty} unit) melebihi jumlah alat rusak yang tercatat ({$freshItem->damaged_stock} unit).",
                        ]);
                    }
                    $freshItem->damaged_stock -= $qty;
                    $freshItem->total_stock = max(0, $freshItem->total_stock - $qty);
                    break;

                case 'perbaikan_selesai':
                    // Alat rusak selesai diperbaiki dan siap masuk kembali ke stok aktif
                    if ($qty > $freshItem->damaged_stock) {
                        throw ValidationException::withMessages([
                            'quantity' => "Jumlah alat selesai perbaikan ({$qty} unit) melebihi stok rusak yang ada ({$freshItem->damaged_stock} unit).",
                        ]);
                    }
                    $freshItem->damaged_stock -= $qty;
                    break;
            }

            $freshItem->save();

            StockAdjustment::create([
                'item_id' => $freshItem->id,
                'user_id' => Auth::id(),
                'type' => $type,
                'quantity' => $qty,
                'note' => $note,
            ]);
        });

        $typeLabels = [
            'tambah' => 'Penambahan stok',
            'kurang' => 'Pengurangan stok',
            'afkir' => 'Pengafkiran alat rusak',
            'perbaikan_selesai' => 'Pengembalian alat selesai perbaikan',
        ];

        return redirect()->route('items.stock.index', $item)
            ->with('success', "{$typeLabels[$type]} sebanyak {$qty} unit berhasil dicatat.");
    }
}
