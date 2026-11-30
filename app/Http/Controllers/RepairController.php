<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RentalItem;
use App\Models\StockAdjustment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RepairController extends Controller
{
    /**
     * Tampilkan daftar alat pendakian yang sedang rusak / butuh perbaikan.
     */
    public function index(Request $request): View
    {
        // 1. Alat yang memiliki stok rusak
        $damagedItems = Item::with('category')
            ->where('damaged_stock', '>', 0)
            ->orderByDesc('damaged_stock')
            ->get();

        // 2. Riwayat pengembalian barang dalam kondisi rusak terbaru
        $recentDamagedReturns = RentalItem::with(['rental.customer', 'item'])
            ->whereIn('return_condition', ['rusak_ringan', 'rusak_berat', 'hilang'])
            ->orderByDesc('updated_at')
            ->paginate(10);

        $totalDamagedStock = Item::sum('damaged_stock');

        return view('repairs.index', compact('damagedItems', 'recentDamagedReturns', 'totalDamagedStock'));
    }

    /**
     * Catat alat selesai diperbaiki dan siap masuk kembali ke stok aktif.
     */
    public function complete(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.required' => 'Jumlah unit selesai perbaikan wajib diisi.',
            'quantity.min' => 'Jumlah minimal 1 unit.',
        ]);

        $qty = (int) $validated['quantity'];

        DB::transaction(function () use ($item, $qty, $validated) {
            $freshItem = Item::lockForUpdate()->findOrFail($item->id);

            if ($qty > $freshItem->damaged_stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah selesai perbaikan ({$qty} unit) melebihi stok rusak yang tercatat ({$freshItem->damaged_stock} unit).",
                ]);
            }

            $freshItem->damaged_stock -= $qty;
            $freshItem->save();

            StockAdjustment::create([
                'item_id' => $freshItem->id,
                'user_id' => Auth::id(),
                'type' => 'perbaikan_selesai',
                'quantity' => $qty,
                'note' => $validated['note'] ?? 'Selesai perbaikan/reparasi alat',
            ]);
        });

        return redirect()->route('repairs.index')
            ->with('success', "Sebanyak {$qty} unit '{$item->name}' selesai diperbaiki dan siap disewakan kembali.");
    }

    /**
     * Afkir alat yang rusak berat / tidak dapat diperbaiki lagi.
     */
    public function afkir(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['required', 'string', 'max:500'],
        ], [
            'quantity.required' => 'Jumlah unit afkir wajib diisi.',
            'note.required' => 'Alasan pengafkiran wajib dicatat untuk audit inventaris.',
        ]);

        $qty = (int) $validated['quantity'];

        DB::transaction(function () use ($item, $qty, $validated) {
            $freshItem = Item::lockForUpdate()->findOrFail($item->id);

            if ($qty > $freshItem->damaged_stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah afkir ({$qty} unit) melebihi stok rusak yang tercatat ({$freshItem->damaged_stock} unit).",
                ]);
            }

            $freshItem->damaged_stock -= $qty;
            $freshItem->total_stock = max(0, $freshItem->total_stock - $qty);
            $freshItem->save();

            StockAdjustment::create([
                'item_id' => $freshItem->id,
                'user_id' => Auth::id(),
                'type' => 'afkir',
                'quantity' => $qty,
                'note' => $validated['note'],
            ]);
        });

        return redirect()->route('repairs.index')
            ->with('success', "Sebanyak {$qty} unit '{$item->name}' telah di-afkir dari aset inventaris.");
    }
}
