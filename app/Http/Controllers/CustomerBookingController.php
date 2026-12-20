<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Setting;
use App\Services\AvailabilityService;
use App\Services\RentalService;
use App\Services\WhatsAppService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerBookingController extends Controller
{
    public function __construct(
        protected RentalService $rentalService,
        protected AvailabilityService $availabilityService,
        protected WhatsAppService $whatsAppService
    ) {}

    /**
     * Tampilkan riwayat booking milik pelanggan yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $customer = $user->customer;
        $statusTab = $request->input('tab', 'all');

        $query = Rental::with(['customer', 'items.item', 'payments'])
            ->where(function ($q) use ($user, $customer) {
                if ($customer) {
                    $q->where('customer_id', $customer->id);
                }
                $q->orWhere('created_by', $user->id);
            });

        match ($statusTab) {
            'pending' => $query->where('status', 'menunggu_konfirmasi'),
            'active' => $query->whereIn('status', ['dikonfirmasi', 'dipinjam']),
            'returned' => $query->where('status', 'dikembalikan'),
            'cancelled' => $query->where('status', 'dibatalkan'),
            default => null,
        };

        $rentals = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        // Metrik Ringkas Pelanggan
        $allRentals = Rental::where(function ($q) use ($user, $customer) {
            if ($customer) {
                $q->where('customer_id', $customer->id);
            }
            $q->orWhere('created_by', $user->id);
        })->get();

        $stats = [
            'total_bookings' => $allRentals->count(),
            'active_bookings' => $allRentals->whereIn('status', ['menunggu_konfirmasi', 'dikonfirmasi', 'dipinjam'])->count(),
            'completed_bookings' => $allRentals->where('status', 'dikembalikan')->count(),
            'total_spent' => $allRentals->where('status', 'dikembalikan')->sum(function ($r) {
                return $r->totalBill();
            }),
        ];

        return view('customer.bookings.index', compact(
            'rentals',
            'statusTab',
            'customer',
            'stats'
        ));
    }

    /**
     * Tampilkan formulir pemesanan / booking sewa mandiri pelanggan.
     */
    public function create(Request $request): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        $items = Item::with('category')
            ->rentable()
            ->where('is_active', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $prefill = [
            'item_id' => $request->input('item_id'),
            'start_date' => $request->input('start_date', ''),
            'end_date' => $request->input('end_date', ''),
            'quantity' => (int) $request->input('quantity', 1),
        ];

        return view('customer.bookings.create', compact('items', 'customer', 'prefill'));
    }

    /**
     * Simpan booking sewa mandiri pelanggan.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.selected_size' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap penyewa wajib diisi.',
            'identity_number.required' => 'Nomor KTP / SIM / identitas resmi wajib diisi.',
            'phone.required' => 'Nomor telepon / WhatsApp aktif wajib diisi.',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai sewa tidak boleh sebelum tanggal mulai sewa.',
            'items.required' => 'Minimal pilih 1 alat pendakian yang ingin disewa.',
            'payment_method.required' => 'Pilih metode pembayaran (QRIS / Tunai).',
        ]);

        // Cari atau buat data profil customer
        $customer = Customer::where('user_id', $user->id)->first();
        if (! $customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'identity_number' => $validated['identity_number'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'notes' => 'Pendaftaran mandiri via portal pelanggan.',
            ]);
        } else {
            $customer->update([
                'name' => $validated['name'],
                'identity_number' => $validated['identity_number'],
                'phone' => $validated['phone'],
                'address' => $validated['address'] ?? $customer->address,
            ]);
        }

        $rentalData = [
            'customer_id' => $customer->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'items' => $validated['items'],
            'deposit' => 0,
            'initial_payment' => 0,
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'menunggu_konfirmasi',
        ];

        $rental = $this->rentalService->createRental($rentalData, $user);

        return redirect()->route('my.bookings.show', $rental)
            ->with('success', "Booking Anda ({$rental->code}) berhasil dibuat! Bukti booking digital telah diterbitkan dan siap diunduh/dicetak.");
    }

    /**
     * Tampilkan detail rincian booking pelanggan.
     */
    public function show(Rental $rental): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        $isOwner = ($customer && $rental->customer_id === $customer->id) ||
            $rental->created_by === $user->id ||
            $user->isAdmin() ||
            $user->isStaff();

        if (! $isOwner) {
            abort(403, 'Anda tidak berhak melihat transaksi booking ini.');
        }

        $rental->load(['customer', 'items.item.category', 'payments', 'statusLogs']);

        $whatsappShopUrl = $this->whatsAppService->getContactShopUrl($rental);
        $businessName = Setting::get('business_name', 'Sagara Outdoor');
        $businessPhone = Setting::get('business_phone', '081234567890');
        $businessAddress = Setting::get('business_address', 'Jl. Rinjani No. 10, Malang, Jawa Timur');

        return view('customer.bookings.show', compact(
            'rental',
            'whatsappShopUrl',
            'businessName',
            'businessPhone',
            'businessAddress'
        ));
    }

    /**
     * Batalkan booking mandiri (hanya jika masih berstatus menunggu_konfirmasi).
     */
    public function cancel(Rental $rental): RedirectResponse
    {
        $user = Auth::user();
        $customer = $user->customer;

        $isOwner = ($customer && $rental->customer_id === $customer->id) ||
            $rental->created_by === $user->id ||
            $user->isAdmin();

        if (! $isOwner) {
            abort(403, 'Anda tidak berhak membatalkan booking ini.');
        }

        if ($rental->status !== 'menunggu_konfirmasi') {
            return redirect()->route('my.bookings.show', $rental)
                ->with('error', 'Booking ini sudah tidak dapat dibatalkan secara mandiri karena sudah diproses oleh staf konter.');
        }

        $this->rentalService->cancelRental($rental, $user, 'Dibatalkan mandiri oleh penyewa.');

        return redirect()->route('my.bookings.show', $rental)
            ->with('success', "Booking {$rental->code} berhasil dibatalkan.");
    }

    /**
     * Tampilkan atau unduh bukti / voucher booking pelanggan (HTML / PDF).
     */
    public function receipt(Request $request, Rental $rental): View|Response
    {
        $user = Auth::user();
        $customer = $user->customer;

        $isOwner = ($customer && $rental->customer_id === $customer->id) ||
            $rental->created_by === $user->id ||
            $user->isAdmin() ||
            $user->isStaff();

        if (! $isOwner) {
            abort(403, 'Anda tidak berhak melihat bukti booking ini.');
        }

        $rental->load(['customer', 'items.item.category', 'payments']);

        $settings = [
            'business_name' => Setting::get('business_name', 'Sagara Outdoor'),
            'business_phone' => Setting::get('business_phone', '08123456789'),
            'business_address' => Setting::get('business_address', 'Jl. Raya Pendakian No. 10, Malang'),
        ];

        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('customer.bookings.receipt-pdf', compact('rental', 'settings'));

            return $pdf->download("Bukti-Booking-{$rental->code}.pdf");
        }

        return view('customer.bookings.receipt', compact('rental', 'settings'));
    }
}
