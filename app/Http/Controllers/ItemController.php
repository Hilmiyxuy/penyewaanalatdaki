<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockAdjustment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Tampilkan katalog dan inventaris alat pendakian.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $status = $request->input('status');
        $type = $request->input('type');

        $query = Item::with('category')
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($q, $categoryId) {
                return $q->where('category_id', $categoryId);
            })
            ->when($type, function ($q, $type) {
                return $q->where('type', $type);
            })
            ->when($status !== null && $status !== '', function ($q) use ($status) {
                if ($status === 'active') {
                    return $q->where('is_active', true);
                } elseif ($status === 'inactive') {
                    return $q->where('is_active', false);
                } elseif ($status === 'damaged') {
                    return $q->where('damaged_stock', '>', 0);
                }
            })
            ->orderBy('category_id')
            ->orderBy('name');

        $items = $query->paginate(12)->withQueryString();

        // Data Ringkasan untuk Header Cards
        $totalItemsCount = Item::count();
        $totalPhysicalStock = Item::sum('total_stock');
        $totalDamagedStock = Item::sum('damaged_stock');

        // Hitung total unit yang sedang dibawa penyewa
        $totalRentedStock = DB::table('rental_items')
            ->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
            ->where('rentals.status', 'dipinjam')
            ->sum('rental_items.quantity');

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact(
            'items',
            'categories',
            'totalItemsCount',
            'totalPhysicalStock',
            'totalDamagedStock',
            'totalRentedStock',
            'search',
            'categoryId',
            'status',
            'type'
        ));
    }

    /**
     * Tampilkan formulir tambah alat baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    /**
     * Simpan data alat baru beserta upload foto.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['nullable', 'in:rent,sale'],
            'size' => ['nullable', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'daily_price' => ['required', 'numeric', 'min:0'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'replacement_value' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Kategori alat wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'code.required' => 'Kode alat wajib diisi.',
            'code.unique' => 'Kode alat sudah digunakan.',
            'name.required' => 'Nama alat wajib diisi.',
            'photo.image' => 'File foto harus berupa format gambar.',
            'photo.mimes' => 'Format foto yang diizinkan adalah: jpeg, png, jpg, webp.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'daily_price.required' => 'Harga sewa per hari wajib diisi.',
            'daily_price.numeric' => 'Harga sewa per hari harus berupa angka.',
            'total_stock.required' => 'Jumlah stok awal wajib diisi.',
            'replacement_value.required' => 'Nilai ganti rugi/denda wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('items', 'public');
            }

            $item = Item::create([
                'category_id' => $validated['category_id'],
                'type' => $validated['type'] ?? 'rent',
                'size' => ! empty($validated['size']) ? trim($validated['size']) : null,
                'code' => strtoupper(trim($validated['code'])),
                'name' => trim($validated['name']),
                'description' => $validated['description'] ?? null,
                'photo' => $photoPath,
                'daily_price' => $validated['daily_price'],
                'total_stock' => $validated['total_stock'],
                'damaged_stock' => 0,
                'replacement_value' => $validated['replacement_value'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            // Catat log riwayat penambahan stok awal jika stok > 0
            if ($item->total_stock > 0) {
                StockAdjustment::create([
                    'item_id' => $item->id,
                    'user_id' => Auth::id(),
                    'type' => 'tambah',
                    'quantity' => $item->total_stock,
                    'note' => 'Pencatatan stok awal inventaris',
                ]);
            }
        });

        return redirect()->route('items.index')
            ->with('success', 'Alat pendakian baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail alat pendakian dan riwayatnya.
     */
    public function show(Item $item): View
    {
        $item->load(['category', 'stockAdjustments.user']);

        // Riwayat sewa terkait alat ini
        $recentRentals = DB::table('rental_items')
            ->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
            ->join('customers', 'rentals.customer_id', '=', 'customers.id')
            ->where('rental_items.item_id', $item->id)
            ->select(
                'rentals.id as rental_id',
                'rentals.code as rental_code',
                'rentals.start_date',
                'rentals.end_date',
                'rentals.status',
                'customers.name as customer_name',
                'rental_items.quantity',
                'rental_items.daily_price',
                'rental_items.subtotal',
                'rental_items.return_condition'
            )
            ->orderByDesc('rentals.created_at')
            ->limit(10)
            ->get();

        // Statistik penggunaan alat
        $totalRentedTimes = DB::table('rental_items')
            ->where('item_id', $item->id)
            ->sum('quantity');

        $totalRevenue = DB::table('rental_items')
            ->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
            ->where('rental_items.item_id', $item->id)
            ->where('rentals.status', 'dikembalikan')
            ->sum('rental_items.subtotal');

        return view('items.show', compact('item', 'recentRentals', 'totalRentedTimes', 'totalRevenue'));
    }

    /**
     * Tampilkan formulir edit alat.
     */
    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    /**
     * Perbarui data alat di database.
     */
    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['nullable', 'in:rent,sale'],
            'size' => ['nullable', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:items,code,'.$item->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'daily_price' => ['required', 'numeric', 'min:0'],
            'replacement_value' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Kategori alat wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'code.required' => 'Kode alat wajib diisi.',
            'code.unique' => 'Kode alat sudah digunakan.',
            'name.required' => 'Nama alat wajib diisi.',
            'photo.image' => 'File foto harus berupa format gambar.',
            'photo.mimes' => 'Format foto yang diizinkan adalah: jpeg, png, jpg, webp.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'daily_price.required' => 'Harga sewa per hari wajib diisi.',
            'daily_price.numeric' => 'Harga sewa per hari harus berupa angka.',
            'replacement_value.required' => 'Nilai ganti rugi/denda wajib diisi.',
        ]);

        $photoPath = $item->photo;
        if ($request->hasFile('photo')) {
            if ($item->photo && Storage::disk('public')->exists($item->photo)) {
                Storage::disk('public')->delete($item->photo);
            }
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'type' => $validated['type'] ?? $item->type ?? 'rent',
            'size' => ! empty($validated['size']) ? trim($validated['size']) : null,
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
            'daily_price' => $validated['daily_price'],
            'replacement_value' => $validated['replacement_value'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('items.show', $item)
            ->with('success', 'Data alat pendakian berhasil diperbarui.');
    }

    /**
     * Hapus alat jika belum pernah disewa atau tidak ada booking aktif.
     */
    public function destroy(Item $item): RedirectResponse
    {
        // Cek apakah sedang ada penyewaan aktif (dipinjam atau dikonfirmasi)
        $hasActiveRental = $item->rentalItems()
            ->whereHas('rental', fn ($q) => $q->whereIn('status', ['dipinjam', 'dikonfirmasi', 'menunggu_konfirmasi']))
            ->exists();

        if ($hasActiveRental) {
            return redirect()->route('items.index')
                ->with('error', "Alat '{$item->name}' tidak dapat dihapus karena sedang dalam transaksi sewa aktif atau booking terkonfirmasi.");
        }

        $itemName = $item->name;
        if ($item->photo && Storage::disk('public')->exists($item->photo)) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->delete();

        return redirect()->route('items.index')
            ->with('success', "Alat '{$itemName}' berhasil dihapus dari sistem.");
    }
}
