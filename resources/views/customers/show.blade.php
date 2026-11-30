<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('customers.index') }}" class="hover:text-emerald-400 transition">Data Pelanggan</a>
                    <span>/</span>
                    <span class="text-slate-300">Profil Pelanggan</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center font-bold text-white text-base shadow-sm">
                        {{ strtoupper(substr($customer->name, 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-white leading-tight">
                            {{ $customer->name }}
                        </h2>
                        <span class="text-xs text-slate-400 font-mono">NIK: {{ $customer->identity_number }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-2.5">
                <a href="{{ \App\Support\Format::waLink($customer->phone, 'Halo Kak ' . $customer->name . ', konfirmasi dari Sagara Outdoor:') }}"
                   target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-semibold text-emerald-300 bg-emerald-500/10 border border-emerald-500/30 hover:bg-emerald-500/20 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    Chat WhatsApp
                </a>

                <a href="{{ route('customers.edit', $customer) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-200 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Data
                </a>

                @if(Auth::user()->role === 'admin')
                    <form method="POST"
                          action="{{ route('customers.destroy', $customer) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center p-2 rounded-xl text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transition"
                                title="Hapus Pelanggan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Loyalty & Bonus Notification Banner -->
        @if($customer->isEligibleForBonus())
            <div class="p-6 rounded-2xl bg-gradient-to-r from-amber-500/25 via-emerald-500/20 to-teal-500/20 border-2 border-amber-500/50 shadow-xl shadow-amber-950/20">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start sm:items-center space-x-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-yellow-400 text-slate-950 flex items-center justify-center font-black text-2xl shadow-lg shrink-0">
                            🎁
                        </div>
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-500 text-slate-950 uppercase tracking-wider">
                                    Target 10x Tercapai &bull; Siap Diberi Bonus
                                </span>
                                <span class="text-xs text-amber-300 font-bold font-mono">
                                    Siklus Saat Ini: {{ $customer->currentCycleBookings() }}/10 Booking
                                </span>
                                @if($customer->bonus_claimed_count > 0)
                                    <span class="text-xs text-slate-400 font-mono">
                                        (Pernah {{ $customer->bonus_claimed_count }}x dapat bonus)
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-white">
                                Pelanggan Berhak Mendapatkan Bonus Loyalitas!
                            </h3>
                            <p class="text-xs text-slate-300 leading-relaxed max-w-3xl">
                                Pelanggan ini telah mengumpulkan 10 booking pada siklus ini (Total seumur hidup: {{ $customer->totalBookingsCount() }}x booking). Berikan reward spesial saat serah terima barang, lalu klik tombol di bawah untuk me-reset penghitung booking kembali ke 0.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 flex items-center">
                        <form method="POST"
                              action="{{ route('customers.claim-bonus', $customer) }}"
                              onsubmit="return confirm('Apakah bonus loyalitas sudah diserahkan kepada {{ $customer->name }}?\n\nSetelah dikonfirmasi, progres booking pelanggan ini akan di-reset kembali ke 0 untuk memulai siklus pengumpulan bonus berikutnya.');">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2.5 rounded-xl font-bold text-xs text-slate-950 bg-amber-400 hover:bg-amber-300 shadow-lg shadow-amber-950/40 transition">
                                <span class="mr-1.5 text-sm">🎁</span>
                                <span>Tandai Bonus Diberikan (Reset ke 0)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">🎯</span>
                    <div>
                        <span class="font-bold text-slate-200 block">Program Reward Loyalitas Pelanggan (Target 10x Booking)</span>
                        <span class="text-slate-400">
                            Siklus saat ini: <strong>{{ $customer->currentCycleBookings() }}/10 booking</strong>. Kurang <strong>{{ $customer->bookingsUntilBonus() }} booking lagi</strong> untuk mendapat bonus berikutnya.
                            <span class="text-slate-500 block sm:inline mt-0.5 sm:mt-0 sm:ml-2">
                                (Total seumur hidup: {{ $customer->totalBookingsCount() }}x @if($customer->bonus_claimed_count > 0)&bull; Bonus didapat: {{ $customer->bonus_claimed_count }}x @endif)
                            </span>
                        </span>
                    </div>
                </div>
                <div class="flex items-center space-x-2 shrink-0">
                    <div class="w-32 bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-700">
                        <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ min(100, ($customer->currentCycleBookings() / 10) * 100) }}%"></div>
                    </div>
                    <span class="text-slate-300 font-mono text-[11px] font-bold">{{ $customer->currentCycleBookings() }}/10</span>
                </div>
            </div>
        @endif

        <!-- Customer Info & Stats Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Info Card -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
                <h3 class="text-xs uppercase font-bold tracking-wider text-slate-400 pb-2 border-b border-slate-800">
                    Informasi Kontak & Identitas
                </h3>

                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs text-slate-400 block">Nomor KTP / SIM</span>
                        <span class="font-mono font-semibold text-white">{{ $customer->identity_number }}</span>
                    </div>

                    <div>
                        <span class="text-xs text-slate-400 block">Nomor WhatsApp / HP</span>
                        <span class="font-mono font-semibold text-white">{{ $customer->phone }}</span>
                    </div>

                    <div>
                        <span class="text-xs text-slate-400 block">Alamat Domisili</span>
                        <span class="text-slate-300">{{ $customer->address ?? '-' }}</span>
                    </div>

                    @if($customer->notes)
                        <div class="pt-2 border-t border-slate-800">
                            <span class="text-xs text-slate-400 block">Catatan Tambahan</span>
                            <span class="text-xs text-slate-300 leading-relaxed">{{ $customer->notes }}</span>
                        </div>
                    @endif

                    <div class="pt-2 border-t border-slate-800 text-[11px] text-slate-500">
                        Terdaftar sejak: @indoDate($customer->created_at, true)
                    </div>
                </div>
            </div>

            <!-- Right: Activity Stats -->
            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col justify-between">
                    <div>
                        <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Transaksi</p>
                        <div class="flex items-baseline space-x-2 mt-2">
                            <span class="text-3xl font-extrabold text-white">{{ $customer->totalBookingsCount() }}</span>
                            @if($customer->isEligibleForBonus())
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                    🎁 Bonus 10x
                                </span>
                            @endif
                        </div>
                    </div>
                    <span class="text-[11px] text-slate-500 mt-3">Akumulasi sewa (Siklus: {{ $customer->currentCycleBookings() }}/10)</span>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col justify-between">
                    <div>
                        <p class="text-xs uppercase font-bold tracking-wider text-cyan-400">Transaksi Aktif</p>
                        <p class="text-3xl font-extrabold text-cyan-400 mt-2">{{ $activeRentalsCount }}</p>
                    </div>
                    <span class="text-[11px] text-cyan-300/80 mt-3">Sedang dipinjam / dikonfirmasi</span>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col justify-between">
                    <div>
                        <p class="text-xs uppercase font-bold tracking-wider text-emerald-400">Total Nilai Sewa</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-2">@rupiah($totalSpent)</p>
                    </div>
                    <span class="text-[11px] text-emerald-300/80 mt-3">Transaksi selesai dikembalikan</span>
                </div>
            </div>
        </div>

        <!-- Rental History Table -->
        <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Riwayat Transaksi Persewaan Pelanggan Ini
                </h3>
                <span class="text-xs text-slate-400">Menampilkan riwayat booking</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-800/60 font-semibold text-slate-400 border-b border-slate-800 uppercase">
                        <tr>
                            <th class="px-6 py-4">Kode Sewa</th>
                            <th class="px-6 py-4">Rentang Tanggal Sewa</th>
                            <th class="px-6 py-4">Daftar Alat Dipinjam</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4 text-center">Status Pembayaran</th>
                            <th class="px-6 py-4 text-center">Status Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($rentals as $rental)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 font-mono font-bold text-white">
                                    <a href="{{ route('rentals.show', $rental) }}" class="text-emerald-400 hover:text-emerald-300 hover:underline transition">
                                        {{ $rental->code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-slate-300">
                                    <p class="font-medium text-white">@indoDate($rental->start_date) &ndash; @indoDate($rental->end_date)</p>
                                    @if($rental->returned_at)
                                        <p class="text-[11px] text-slate-400 mt-0.5">Dikembalikan: @indoDate($rental->returned_at, true)</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1 max-w-sm">
                                        @foreach($rental->rentalItems as $ri)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-slate-800 text-slate-300 border border-slate-700">
                                                {{ $ri->quantity }}x {{ $ri->item->name ?? 'Alat' }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-emerald-400">@rupiah($rental->rental_total + $rental->late_fee + $rental->damage_fee)</p>
                                    @if($rental->late_fee > 0 || $rental->damage_fee > 0)
                                        <p class="text-[10px] text-amber-300 mt-0.5">
                                            Termasuk Denda (@rupiah($rental->late_fee + $rental->damage_fee))
                                        </p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $totalBill = $rental->rental_total + $rental->late_fee + $rental->damage_fee;
                                        $remaining = $totalBill - $rental->paid_amount;
                                    @endphp
                                    @if($remaining <= 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Kurang @rupiah($remaining)
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($rental->status === 'dikembalikan')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300">
                                            Dikembalikan
                                        </span>
                                    @elseif($rental->status === 'dipinjam')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-500/20 text-cyan-300">
                                            Dipinjam
                                        </span>
                                    @elseif($rental->status === 'dikonfirmasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300">
                                            Dikonfirmasi
                                        </span>
                                    @elseif($rental->status === 'dibatalkan')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-500/20 text-rose-300">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-700 text-slate-300">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada transaksi sewa untuk pelanggan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($rentals->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
