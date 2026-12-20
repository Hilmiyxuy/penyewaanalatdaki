<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Setting;
use App\Services\AvailabilityService;
use App\Services\RentalService;
use App\Services\ReturnService;
use App\Services\WhatsAppService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function __construct(
        protected RentalService $rentalService,
        protected ReturnService $returnService,
        protected AvailabilityService $availabilityService,
        protected WhatsAppService $whatsAppService
    ) {}

    /**
     * Tampilkan daftar transaksi penyewaan.
     */
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $search = $request->input('search');
        $date = $request->input('date');

        $query = Rental::with(['customer' => fn ($q) => $q->withCount('rentals'), 'items.item', 'creator'])
            ->when($status, function ($q, $status) {
                return $q->where('status', $status);
            })
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhere('identity_number', 'like', "%{$search}%");
                        });
                });
            })
            ->when($date, function ($q, $date) {
                return $q->where(function ($sub) use ($date) {
                    $sub->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date);
                });
            })
            ->orderByDesc('created_at');

        $rentals = $query->paginate(12)->withQueryString();

        // Statistik Cepat untuk Toolbar
        $countPending = Rental::where('status', 'menunggu_konfirmasi')->count();
        $countConfirmed = Rental::where('status', 'dikonfirmasi')->count();
        $countActive = Rental::where('status', 'dipinjam')->count();
        $countReturned = Rental::where('status', 'dikembalikan')->count();

        return view('rentals.index', compact(
            'rentals',
            'status',
            'search',
            'date',
            'countPending',
            'countConfirmed',
            'countActive',
            'countReturned'
        ));
    }

    /**
     * Tampilkan formulir pembuatan booking sewa baru.
     */
    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();
        $items = Item::with('category')->rentable()->where('is_active', true)->orderBy('name')->get();

        return view('rentals.create', compact('customers', 'items'));
    }

    /**
     * Endpoint API JSON untuk pengecekan ketersediaan & hitung estimasi biaya via AJAX.
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'items' => ['required', 'array'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.selected_size' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $check = $this->availabilityService->checkAvailability(
            $validated['items'],
            $validated['start_date'],
            $validated['end_date']
        );

        $cost = $this->rentalService->calculateRentalCosts(
            $validated['items'],
            $validated['start_date'],
            $validated['end_date']
        );

        return response()->json([
            'is_available' => $check['is_available'],
            'errors' => $check['errors'],
            'details' => $check['details'],
            'duration' => $cost['duration'],
            'total_rental' => $cost['total_rental'],
            'items_calculated' => $cost['items'],
        ]);
    }

    /**
     * Simpan transaksi penyewaan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.selected_size' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'deposit' => ['nullable', 'numeric', 'min:0'],
            'initial_payment' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_id.required' => 'Penyewa / pelanggan wajib dipilih.',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai sewa tidak boleh sebelum tanggal mulai.',
            'items.required' => 'Minimal pilih satu alat pendakian yang disewa.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $rental = $this->rentalService->createRental($validated, Auth::user());

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Transaksi sewa {$rental->code} berhasil dibuat.");
    }

    /**
     * Tampilkan detail transaksi penyewaan, rincian barang, pembayaran, & log status.
     */
    public function show(Rental $rental): View
    {
        $rental->load(['customer' => fn ($q) => $q->withCount('rentals'), 'creator', 'items.item.category', 'payments', 'statusLogs.user']);

        $settings = [
            'business_name' => Setting::get('business_name', 'Sagara Outdoor'),
            'business_phone' => Setting::get('business_phone', '08123456789'),
            'business_address' => Setting::get('business_address', 'Jl. Pendaki No. 10'),
        ];

        $whatsappUrls = [
            'confirmation' => $this->whatsAppService->getConfirmationUrl($rental),
            'pickup' => $this->whatsAppService->getPickupReminderUrl($rental),
            'return' => $this->whatsAppService->getReturnReminderUrl($rental),
            'invoice' => $this->whatsAppService->getInvoiceSummaryUrl($rental),
            'direct' => $this->whatsAppService->buildUrl(
                $rental->customer?->phone ?? '',
                "Halo Kak {$rental->customer?->name}, kami dari {$settings['business_name']} ingin mengonfirmasi perihal transaksi sewa {$rental->code}."
            ),
        ];

        return view('rentals.show', compact('rental', 'settings', 'whatsappUrls'));
    }

    /**
     * Konfirmasi booking yang berstatus menunggu_konfirmasi.
     */
    public function confirm(Request $request, Rental $rental): RedirectResponse
    {
        $paymentAmount = $request->filled('payment_amount') ? (float) $request->input('payment_amount') : null;
        $paymentMethod = $request->input('payment_method');

        $this->rentalService->confirmRental($rental, Auth::user(), $paymentAmount, $paymentMethod);

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Transaksi {$rental->code} berhasil dikonfirmasi.");
    }

    /**
     * Tampilkan halaman serah terima barang (pengambilan alat).
     */
    public function pickupForm(Rental $rental): View
    {
        $rental->load(['customer', 'items.item']);

        return view('rentals.pickup', compact('rental'));
    }

    /**
     * Proses pengambilan barang oleh pelanggan (status: dipinjam).
     */
    public function pickup(Request $request, Rental $rental): RedirectResponse
    {
        $paymentAmount = $request->filled('payment_amount') ? (float) $request->input('payment_amount') : null;
        $paymentMethod = $request->input('payment_method');

        $this->rentalService->processPickup($rental, Auth::user(), $paymentAmount, $paymentMethod);

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Barang berhasil diserahterimakan kepada penyewa. Status transaksi menjadi 'dipinjam'.");
    }

    /**
     * Tampilkan formulir pengembalian barang dan kalkulasi denda otomatis.
     */
    public function returnForm(Rental $rental): View
    {
        $rental->load(['customer', 'items.item']);
        $lateFeeInfo = $this->returnService->calculateLateFee($rental, Carbon::now());

        $settings = [
            'damage_light_percent' => (float) Setting::get('damage_light_percent', '25'),
            'damage_heavy_percent' => (float) Setting::get('damage_heavy_percent', '75'),
            'lost_percent' => (float) Setting::get('lost_percent', '100'),
        ];

        return view('rentals.return', compact('rental', 'lateFeeInfo', 'settings'));
    }

    /**
     * Simpan proses pengembalian alat dan penyesuaian denda.
     */
    public function processReturn(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.condition' => ['required', 'in:baik,rusak_ringan,rusak_berat,hilang'],
            'items.*.returned_quantity' => ['required', 'integer', 'min:1'],
            'settlement_amount' => ['nullable', 'numeric', 'min:0'],
            'refund_deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'method' => ['nullable', 'in:tunai,transfer'],
        ]);

        $this->returnService->processReturn(
            $rental,
            $validated['items'],
            Auth::user(),
            [
                'settlement_amount' => $validated['settlement_amount'] ?? 0,
                'refund_deposit_amount' => $validated['refund_deposit_amount'] ?? 0,
                'method' => $validated['method'] ?? 'tunai',
            ]
        );

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Pengembalian barang untuk transaksi {$rental->code} berhasil diproses.");
    }

    /**
     * Batalkan booking rental.
     */
    public function cancel(Request $request, Rental $rental): RedirectResponse
    {
        $reason = $request->input('reason');
        $this->rentalService->cancelRental($rental, Auth::user(), $reason);

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Transaksi sewa {$rental->code} telah dibatalkan dan stok dilepas.");
    }

    /**
     * Tambahkan catatan pembayaran baru secara manual.
     */
    public function addPayment(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'type' => ['required', 'in:dp,pelunasan,denda,pengembalian_deposit'],
            'method' => ['required', 'in:tunai,transfer'],
        ], [
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.min' => 'Nominal pembayaran minimal Rp 1.000.',
        ]);

        $this->rentalService->recordPayment(
            $rental,
            (float) $validated['amount'],
            $validated['type'],
            $validated['method'],
            Auth::user()
        );

        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Tampilkan atau unduh nota / invoice PDF (Bagian 8).
     */
    public function invoice(Request $request, Rental $rental): View|Response
    {
        $rental->load(['customer', 'items.item', 'payments', 'creator']);

        $settings = [
            'business_name' => Setting::get('business_name', 'Sagara Outdoor'),
            'business_phone' => Setting::get('business_phone', '08123456789'),
            'business_address' => Setting::get('business_address', 'Jl. Raya Pendakian No. 10, Malang'),
        ];

        // Jika parameter ?pdf=1 atau request pdf
        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('rentals.invoice-pdf', compact('rental', 'settings'));

            return $pdf->download("Nota-{$rental->code}.pdf");
        }

        return view('rentals.invoice', compact('rental', 'settings'));
    }
}
