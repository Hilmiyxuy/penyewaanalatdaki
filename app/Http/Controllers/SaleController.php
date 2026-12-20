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

class SaleController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {}

    /**
     * Tampilkan daftar transaksi penjualan barang (Admin & Staf).
     */
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $sales = Sale::with(['items.item', 'customer', 'creator'])
            ->when($status, function ($q, $status) {
                return $q->where('status', $status);
            })
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('buyer_name', 'like', "%{$search}%")
                        ->orWhere('buyer_phone', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $countPending = Sale::where('status', 'menunggu_konfirmasi')->count();
        $countCompleted = Sale::where('status', 'selesai')->count();
        $totalSalesRevenue = (float) Sale::where('status', 'selesai')->sum('total_amount');

        return view('sales.index', compact(
            'sales',
            'status',
            'search',
            'countPending',
            'countCompleted',
            'totalSalesRevenue'
        ));
    }

    /**
     * Tampilkan formulir kasir penjualan barang baru (Admin & Staf).
     */
    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $items = Item::with('category')
            ->sellable()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $prefillItemId = $request->input('item_id');

        return view('sales.create', compact('customers', 'items', 'prefillItemId'));
    }

    /**
     * Simpan transaksi penjualan langsung (langsung selesai/lunas di kasir).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'buyer_name' => ['required_without:customer_id', 'nullable', 'string', 'max:255'],
            'buyer_phone' => ['nullable', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.selected_size' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'buyer_name.required_without' => 'Nama pembeli wajib diisi jika tidak memilih pelanggan terdaftar.',
            'items.required' => 'Minimal pilih 1 barang yang dijual.',
            'payment_method.required' => 'Pilih metode pembayaran.',
        ]);

        $buyerName = $validated['buyer_name'] ?? '';
        $buyerPhone = $validated['buyer_phone'] ?? null;

        if (! empty($validated['customer_id'])) {
            $customer = Customer::find($validated['customer_id']);
            if ($customer) {
                $buyerName = $buyerName !== '' ? $buyerName : $customer->name;
                $buyerPhone = $buyerPhone ?: $customer->phone;
            }
        }

        $sale = $this->saleService->createSale([
            'customer_id' => $validated['customer_id'] ?? null,
            'buyer_name' => $buyerName,
            'buyer_phone' => $buyerPhone,
            'items' => $validated['items'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
        ], Auth::user(), true);

        return redirect()->route('sales.show', $sale)
            ->with('success', "Penjualan {$sale->code} berhasil dicatat dan stok barang otomatis berkurang.");
    }

    /**
     * Tampilkan detail transaksi penjualan barang.
     */
    public function show(Sale $sale): View
    {
        $sale->load(['items.item.category', 'customer', 'creator']);

        return view('sales.show', compact('sale'));
    }

    /**
     * Konfirmasi pesanan pembelian online menjadi Lunas / Selesai.
     */
    public function confirm(Sale $sale): RedirectResponse
    {
        $this->saleService->confirmAndCompleteSale($sale);

        return redirect()->route('sales.show', $sale)
            ->with('success', "Penjualan {$sale->code} telah dikonfirmasi lunas & selesai.");
    }

    /**
     * Batalkan penjualan dan kembalikan stok barang.
     */
    public function cancel(Sale $sale): RedirectResponse
    {
        $this->saleService->cancelSale($sale, Auth::user());

        return redirect()->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->code} dibatalkan dan stok dikembalikan ke inventaris.");
    }
}
