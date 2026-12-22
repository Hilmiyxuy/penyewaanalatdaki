<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Sale;
use App\Services\RentalService;
use App\Services\SaleService;
use App\Support\Cart;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        protected RentalService $rentalService,
        protected SaleService $saleService
    ) {}

    /**
     * Tampilkan isi keranjang gabungan (Alat Sewa & Barang Dijual) beserta form 1x checkout.
     */
    public function index(): View
    {
        $detailed = Cart::detailed();
        $rentItems = $detailed['rent_items'];
        $saleItems = $detailed['sale_items'];

        $user = Auth::user();
        $customer = $user?->customer;

        $defaultStartDate = old('start_date', Carbon::now()->addDay()->format('Y-m-d'));
        $defaultEndDate = old('end_date', Carbon::now()->addDays(3)->format('Y-m-d'));

        return view('cart.index', compact(
            'rentItems',
            'saleItems',
            'customer',
            'defaultStartDate',
            'defaultEndDate'
        ));
    }

    /**
     * Tambahkan item dari Katalog Sewa atau Katalog Barang Dijual ke keranjang.
     */
    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'selected_size' => ['nullable', 'string', 'max:50'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $item = Item::where('is_active', true)->findOrFail($validated['item_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);
        $selectedSize = $validated['selected_size'] ?? null;

        if (! empty($selectedSize) && count($item->available_sizes) > 0 && ! in_array($selectedSize, $item->available_sizes, true)) {
            return redirect()->back()->with('error', 'Ukuran yang dipilih tidak tersedia untuk item ini.');
        }

        if ($item->isForSale()) {
            $ready = max(0, (int) $item->total_stock - (int) $item->damaged_stock);
            if ($ready < $quantity) {
                return redirect()->back()->with('error', "Stok '{$item->name}' tidak mencukupi (tersedia {$ready} pcs).");
            }
        } elseif ($item->available_stock <= 0) {
            return redirect()->back()->with('error', "Stok alat '{$item->name}' saat ini sedang habis.");
        }

        Cart::add($item, $selectedSize, $quantity);

        $sizeLabel = $selectedSize ? " (Ukuran: {$selectedSize})" : '';

        return redirect()->back()
            ->with('cart_success', "'{$item->name}'{$sizeLabel} berhasil ditambahkan ke keranjang.");
    }

    /**
     * Perbarui jumlah atau ukuran item di keranjang.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100'],
            'selected_size' => ['nullable', 'string', 'max:50'],
        ]);

        Cart::update($validated['key'], (int) $validated['quantity'], $validated['selected_size'] ?? null);

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    /**
     * Hapus satu baris item dari keranjang.
     */
    public function remove(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
        ]);

        Cart::remove($validated['key']);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Kosongkan keranjang.
     */
    public function clear(): RedirectResponse
    {
        Cart::clear();

        return redirect()->route('cart.index')->with('success', 'Keranjang telah dikosongkan.');
    }

    /**
     * Proses 1x checkout gabungan (membuat transaksi sewa dan/atau pembelian sekaligus).
     */
    public function checkout(Request $request): RedirectResponse
    {
        $detailed = Cart::detailed();
        $rentItems = $detailed['rent_items'];
        $saleItems = $detailed['sale_items'];

        if ($rentItems->isEmpty() && $saleItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang Anda masih kosong. Silakan pilih alat sewa atau barang terlebih dahulu.');
        }

        $hasRent = $rentItems->isNotEmpty();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'identity_number' => [$hasRent ? 'required' : 'nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
        ];

        if ($hasRent) {
            $rules['start_date'] = ['required', 'date'];
            $rules['end_date'] = ['required', 'date', 'after_or_equal:start_date'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap pemesan wajib diisi.',
            'phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'identity_number.required' => 'Nomor KTP / SIM wajib diisi karena Anda menyewa alat.',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai sewa tidak boleh sebelum tanggal mulai sewa.',
            'payment_method.required' => 'Pilih metode pembayaran (QRIS / Tunai).',
        ]);

        $user = Auth::user();

        $result = DB::transaction(function () use ($user, $validated, $rentItems, $saleItems, $hasRent) {
            $customer = Customer::where('user_id', $user->id)->first();

            if ($hasRent) {
                if (! $customer) {
                    $customer = Customer::create([
                        'user_id' => $user->id,
                        'name' => $validated['name'],
                        'identity_number' => $validated['identity_number'],
                        'phone' => $validated['phone'],
                        'address' => $validated['address'] ?? null,
                        'notes' => 'Pendaftaran mandiri via keranjang checkout.',
                    ]);
                } else {
                    $customer->update([
                        'name' => $validated['name'],
                        'identity_number' => $validated['identity_number'],
                        'phone' => $validated['phone'],
                        'address' => $validated['address'] ?? $customer->address,
                    ]);
                }
            }

            $rental = null;
            $sale = null;

            if ($rentItems->isNotEmpty()) {
                $rental = $this->rentalService->createRental([
                    'customer_id' => $customer->id,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'items' => $rentItems->map(fn ($row) => [
                        'item_id' => $row['item_id'],
                        'selected_size' => $row['selected_size'],
                        'quantity' => $row['quantity'],
                    ])->values()->toArray(),
                    'deposit' => 0,
                    'initial_payment' => 0,
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                    'status' => 'menunggu_konfirmasi',
                ], $user);
            }

            if ($saleItems->isNotEmpty()) {
                $sale = $this->saleService->createSale([
                    'customer_id' => $customer?->id,
                    'buyer_name' => $validated['name'],
                    'buyer_phone' => $validated['phone'],
                    'items' => $saleItems->map(fn ($row) => [
                        'item_id' => $row['item_id'],
                        'selected_size' => $row['selected_size'],
                        'quantity' => $row['quantity'],
                    ])->values()->toArray(),
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                ], $user, false);
            }

            return compact('rental', 'sale');
        });

        Cart::clear();

        if ($result['rental'] && $result['sale']) {
            return redirect()->route('cart.success', [
                'rental' => $result['rental']->id,
                'sale' => $result['sale']->id,
            ])->with('success', 'Checkout gabungan berhasil! Pesanan sewa dan pembelian barang Anda telah dibuat bersamaan.');
        }

        if ($result['rental']) {
            return redirect()->route('my.bookings.show', $result['rental'])
                ->with('success', "Checkout berhasil! Booking sewa {$result['rental']->code} telah diterbitkan.");
        }

        return redirect()->route('my.purchases.show', $result['sale'])
            ->with('success', "Checkout berhasil! Pesanan pembelian {$result['sale']->code} telah diterbitkan.");
    }

    /**
     * Tampilkan halaman ringkasan setelah checkout gabungan (Sewa + Beli sekaligus).
     */
    public function success(Request $request): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        $rental = null;
        if ($request->filled('rental')) {
            $rental = Rental::with(['items.item', 'customer'])->findOrFail($request->input('rental'));
            $isOwner = ($customer && $rental->customer_id === $customer->id) ||
                $rental->created_by === $user->id ||
                in_array($user->role, ['admin', 'staff']);
            abort_unless($isOwner, 403);
        }

        $sale = null;
        if ($request->filled('sale')) {
            $sale = Sale::with(['items.item', 'customer'])->findOrFail($request->input('sale'));
            $isOwner = ($customer && $sale->customer_id === $customer->id) ||
                $sale->created_by === $user->id ||
                in_array($user->role, ['admin', 'staff']);
            abort_unless($isOwner, 403);
        }

        return view('cart.success', compact('rental', 'sale'));
    }
}
