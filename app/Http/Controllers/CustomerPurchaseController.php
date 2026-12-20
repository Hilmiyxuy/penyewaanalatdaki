<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerPurchaseController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {}

    /**
     * Tampilkan riwayat pembelian barang milik pelanggan.
     */
    public function index(): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        $sales = Sale::with(['items.item', 'customer'])
            ->where(function ($q) use ($user, $customer) {
                if ($customer) {
                    $q->where('customer_id', $customer->id);
                }
                $q->orWhere('created_by', $user->id);
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('customer.purchases.index', compact('sales', 'customer'));
    }

    /**
     * Tampilkan formulir pembelian barang habis pakai (beli putus).
     */
    public function create(Request $request): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        $items = Item::with('category')
            ->sellable()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $prefillItemId = $request->input('item_id');

        return view('customer.purchases.create', compact('items', 'customer', 'prefillItemId'));
    }

    /**
     * Simpan pesanan pembelian barang pelanggan.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'buyer_name' => ['required', 'string', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.selected_size' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'buyer_name.required' => 'Nama pembeli wajib diisi.',
            'buyer_phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'items.required' => 'Minimal pilih 1 barang untuk dibeli.',
            'payment_method.required' => 'Pilih metode pembayaran (QRIS / Tunai).',
        ]);

        $customer = Customer::where('user_id', $user->id)->first();

        $sale = $this->saleService->createSale([
            'customer_id' => $customer?->id,
            'buyer_name' => $validated['buyer_name'],
            'buyer_phone' => $validated['buyer_phone'],
            'items' => $validated['items'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
        ], $user, false);

        return redirect()->route('my.purchases.show', $sale)
            ->with('success', "Pesanan pembelian {$sale->code} berhasil dibuat! Silakan lakukan pembayaran di basecamp atau QRIS.");
    }

    /**
     * Tampilkan detail nota pembelian pelanggan.
     */
    public function show(Sale $sale): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        $isOwner = ($customer && $sale->customer_id === $customer->id) ||
            $sale->created_by === $user->id ||
            in_array($user->role, ['admin', 'staff']);

        if (! $isOwner) {
            abort(403, 'Anda tidak memiliki izin mengakses transaksi pembelian ini.');
        }

        $sale->load(['items.item.category', 'customer', 'creator']);

        return view('customer.purchases.show', compact('sale'));
    }

    /**
     * Batalkan pesanan pembelian pelanggan selama masih menunggu konfirmasi.
     */
    public function cancel(Sale $sale): RedirectResponse
    {
        $user = Auth::user();
        $customer = $user->customer;

        $isOwner = ($customer && $sale->customer_id === $customer->id) ||
            $sale->created_by === $user->id;

        if (! $isOwner && ! in_array($user->role, ['admin', 'staff'])) {
            abort(403, 'Anda tidak memiliki izin membatalkan pesanan ini.');
        }

        if ($sale->status !== 'menunggu_konfirmasi') {
            return redirect()->route('my.purchases.show', $sale)
                ->with('error', 'Pesanan yang sudah lunas/dibatalkan tidak dapat dibatalkan lagi.');
        }

        $this->saleService->cancelSale($sale, $user);

        return redirect()->route('my.purchases.show', $sale)
            ->with('success', "Pesanan {$sale->code} berhasil dibatalkan dan stok barang dikembalikan.");
    }
}
