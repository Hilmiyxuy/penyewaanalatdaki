<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Tampilkan direktori data pelanggan.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $customers = Customer::withCount('rentals')
            ->when($search, function ($query, $search) {
                return $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('identity_number', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $totalCustomers = Customer::count();

        return view('customers.index', compact('customers', 'totalCustomers', 'search'));
    }

    /**
     * Tampilkan formulir pendaftaran pelanggan baru.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Simpan data pelanggan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap pelanggan wajib diisi.',
            'identity_number.required' => 'Nomor KTP / identitas wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'notes.max' => 'Catatan pelanggan maksimal 1000 karakter.',
        ]);

        $customer = Customer::create($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Data pelanggan berhasil didaftarkan.');
    }

    /**
     * Tampilkan profil dan riwayat transaksi sewa pelanggan.
     */
    public function show(Customer $customer): View
    {
        $customer->loadCount('rentals');

        $rentals = $customer->rentals()
            ->with(['rentalItems.item'])
            ->orderByDesc('created_at')
            ->paginate(10);

        // Statistik pelanggan
        $totalSpent = $customer->rentals()
            ->where('status', 'dikembalikan')
            ->sum('rental_total');

        $activeRentalsCount = $customer->rentals()
            ->whereIn('status', ['dipinjam', 'dikonfirmasi', 'menunggu_konfirmasi'])
            ->count();

        return view('customers.show', compact('customer', 'rentals', 'totalSpent', 'activeRentalsCount'));
    }

    /**
     * Tampilkan formulir ubah data pelanggan.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Perbarui data pelanggan di database.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap pelanggan wajib diisi.',
            'identity_number.required' => 'Nomor KTP / identitas wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'notes.max' => 'Catatan pelanggan maksimal 1000 karakter.',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus data pelanggan (khusus Admin).
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $rentalCount = $customer->rentals()->count();

        if ($rentalCount > 0) {
            return redirect()->route('customers.index')
                ->with('error', "Pelanggan '{$customer->name}' tidak dapat dihapus karena memiliki {$rentalCount} riwayat transaksi sewa.");
        }

        $customerName = $customer->name;
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', "Pelanggan '{$customerName}' berhasil dihapus.");
    }

    /**
     * Konfirmasi pemberian bonus loyalitas 10x dan reset hitungan siklus ke 0.
     */
    public function claimBonus(Request $request, Customer $customer): RedirectResponse
    {
        if (! $customer->isEligibleForBonus()) {
            return back()->with('error', 'Pelanggan belum mencapai 10x booking pada siklus ini.');
        }

        $customer->claimBonus();

        return back()->with('success', "Bonus loyalitas berhasil diserahkan kepada {$customer->name}! Penghitung progres booking telah di-reset kembali ke 0 untuk siklus bonus berikutnya.");
    }
}
