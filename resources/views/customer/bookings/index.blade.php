<x-app-layout>
    <x-slot name="title">Riwayat Booking Saya - Sagara Outdoor</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Riwayat Booking &amp; Penyewaan Saya</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola dan pantau status pemesanan alat pendakian, nota digital, dan jadwal serah terima barang.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold shadow transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Katalog Alat
                </a>

                <a href="{{ route('my.bookings.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Booking Sewa Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        <!-- Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-4 shadow-xl">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Pemesanan</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['total_bookings'] }}</span>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Sepanjang waktu</span>
            </div>

            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-4 shadow-xl">
                <span class="text-[11px] font-bold text-amber-400 uppercase tracking-wider block">Booking Aktif</span>
                <span class="text-2xl font-extrabold text-amber-300 mt-1 block">{{ $stats['active_bookings'] }}</span>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Menunggu / dipinjam</span>
            </div>

            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-4 shadow-xl">
                <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider block">Selesai / Kembali</span>
                <span class="text-2xl font-extrabold text-emerald-300 mt-1 block">{{ $stats['completed_bookings'] }}</span>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Transaksi tuntas</span>
            </div>

            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-4 shadow-xl">
                <span class="text-[11px] font-bold text-cyan-400 uppercase tracking-wider block">Total Pengeluaran</span>
                <span class="text-xl font-extrabold text-cyan-300 mt-1 block">
                    Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Penyewaan selesai</span>
            </div>
        </div>

        <!-- Filter Status Tabs -->
        <div class="flex items-center space-x-2 border-b border-slate-800 pb-3 text-xs overflow-x-auto custom-scrollbar">
            <a href="{{ route('my.bookings.index') }}"
               class="px-3.5 py-2 rounded-xl font-semibold whitespace-nowrap transition {{ empty($statusTab) || $statusTab === 'all' ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Semua Transaksi
            </a>
            <a href="{{ route('my.bookings.index', ['tab' => 'pending']) }}"
               class="px-3.5 py-2 rounded-xl font-semibold whitespace-nowrap transition {{ $statusTab === 'pending' ? 'bg-amber-600 text-white' : 'bg-slate-900 text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Menunggu Konfirmasi
            </a>
            <a href="{{ route('my.bookings.index', ['tab' => 'active']) }}"
               class="px-3.5 py-2 rounded-xl font-semibold whitespace-nowrap transition {{ $statusTab === 'active' ? 'bg-cyan-600 text-white' : 'bg-slate-900 text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Aktif &amp; Dipinjam
            </a>
            <a href="{{ route('my.bookings.index', ['tab' => 'returned']) }}"
               class="px-3.5 py-2 rounded-xl font-semibold whitespace-nowrap transition {{ $statusTab === 'returned' ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Selesai / Dikembalikan
            </a>
            <a href="{{ route('my.bookings.index', ['tab' => 'cancelled']) }}"
               class="px-3.5 py-2 rounded-xl font-semibold whitespace-nowrap transition {{ $statusTab === 'cancelled' ? 'bg-rose-600 text-white' : 'bg-slate-900 text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Dibatalkan
            </a>
        </div>

        <!-- Booking List Table -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            @if($rentals->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/80 border-b border-slate-800">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Kode Booking</th>
                                <th class="py-3.5 px-4 font-bold">Jadwal Sewa</th>
                                <th class="py-3.5 px-4 font-bold">Rincian Alat</th>
                                <th class="py-3.5 px-4 text-center font-bold">Status</th>
                                <th class="py-3.5 px-4 text-right font-bold">Total Sewa</th>
                                <th class="py-3.5 px-4 text-right font-bold">Sisa Bayar</th>
                                <th class="py-3.5 px-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach($rentals as $rental)
                                @php
                                    $duration = $rental->duration();
                                    $statusBadge = match($rental->status) {
                                        'menunggu_konfirmasi' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                        'dikonfirmasi' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                        'dipinjam' => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30',
                                        'dikembalikan' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                        'dibatalkan' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                                        default => 'bg-slate-700 text-slate-300 border-slate-600',
                                    };
                                    $statusLabel = match($rental->status) {
                                        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                                        'dikonfirmasi' => 'Dikonfirmasi',
                                        'dipinjam' => 'Sedang Dipinjam',
                                        'dikembalikan' => 'Selesai / Kembali',
                                        'dibatalkan' => 'Dibatalkan',
                                        default => ucfirst($rental->status),
                                    };
                                @endphp
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="py-3.5 px-4 font-mono font-bold text-white text-xs whitespace-nowrap">
                                        <a href="{{ route('my.bookings.show', $rental) }}" class="text-emerald-400 hover:underline">
                                            {{ $rental->code }}
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs whitespace-nowrap">
                                        <div class="font-medium text-slate-200">
                                            {{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            s/d {{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y') }} ({{ $duration }} hari)
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs">
                                        <div class="text-slate-300 font-medium">
                                            {{ $rental->items->sum('quantity') }} unit alat:
                                        </div>
                                        <div class="text-[11px] text-slate-400 truncate max-w-xs">
                                            {{ $rental->items->map(fn($i) => ($i->item?->name ?? 'Alat') . ' (' . $i->quantity . ')')->join(', ') }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $statusBadge }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-mono font-semibold text-white whitespace-nowrap">
                                        Rp {{ number_format($rental->rental_total, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-mono whitespace-nowrap text-xs">
                                        @if($rental->remainingPayment() <= 0)
                                            <span class="text-emerald-400 font-bold">Lunas</span>
                                        @else
                                            <span class="text-amber-400 font-medium">
                                                Rp {{ number_format($rental->remainingPayment(), 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('my.bookings.show', $rental) }}"
                                               class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                                                Detail
                                            </a>
                                            <a href="{{ route('my.bookings.receipt', $rental) }}"
                                               target="_blank"
                                               title="Lihat / Cetak Bukti Booking"
                                               class="p-1 rounded-lg bg-emerald-950/40 hover:bg-emerald-900/50 text-emerald-400 border border-emerald-500/30 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 border-t border-slate-800">
                    {{ $rentals->links() }}
                </div>
            @else
                <div class="py-12 px-4 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-white">Belum Ada Transaksi Booking</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                        Anda belum memiliki riwayat booking perlengkapan pendakian gunung. Jelajahi katalog dan pesan kebutuhan ekspedisi Anda sekarang.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('catalog.index') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition">
                            Lihat Katalog Alat
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
