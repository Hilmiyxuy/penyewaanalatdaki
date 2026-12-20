<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Laporan Keuangan &amp; Rekap Pendapatan</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Rekapitulasi pendapatan sewa, denda keterlambatan, denda kerusakan, dan arus deposit per periode.
                </p>
            </div>

            <!-- Export Buttons -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('reports.finance.export-excel', request()->all()) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold shadow transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel (.csv)
                </a>

                <a href="{{ route('reports.finance.export-pdf', request()->all()) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        <!-- Filter Toolbar -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
            <form method="GET" action="{{ route('reports.finance') }}" class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <!-- Preset Buttons -->
                <div class="flex flex-wrap items-center gap-1.5 text-xs">
                    <span class="text-slate-400 font-semibold mr-1">Filter Cepat:</span>
                    <a href="{{ route('reports.finance', ['preset' => 'today']) }}"
                       class="px-3 py-1.5 rounded-lg font-medium transition {{ $preset === 'today' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('reports.finance', ['preset' => 'this_week']) }}"
                       class="px-3 py-1.5 rounded-lg font-medium transition {{ $preset === 'this_week' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Minggu Ini
                    </a>
                    <a href="{{ route('reports.finance', ['preset' => 'this_month']) }}"
                       class="px-3 py-1.5 rounded-lg font-medium transition {{ $preset === 'this_month' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Bulan Ini
                    </a>
                    <a href="{{ route('reports.finance', ['preset' => 'this_year']) }}"
                       class="px-3 py-1.5 rounded-lg font-medium transition {{ $preset === 'this_year' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Tahun Ini
                    </a>
                    <a href="{{ route('reports.finance', ['preset' => 'all']) }}"
                       class="px-3 py-1.5 rounded-lg font-medium transition {{ $preset === 'all' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Semua Waktu
                    </a>
                </div>

                <!-- Custom Date Range -->
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-400 font-semibold">Rentang:</span>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                           class="bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white focus:ring-emerald-500 focus:border-emerald-500">
                    <span class="text-slate-400">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                           class="bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white focus:ring-emerald-500 focus:border-emerald-500">
                    <button type="submit"
                            class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Pendapatan Kotor -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Omzet / Kotor</span>
                    <span class="p-1.5 rounded-lg bg-emerald-500/10 text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-emerald-400 font-mono">
                        Rp {{ number_format($summary['total_gross'], 0, ',', '.') }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Sewa murni + seluruh denda</p>
            </div>

            <!-- Sewa Pokok -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pendapatan Sewa Murni</span>
                    <span class="p-1.5 rounded-lg bg-teal-500/10 text-teal-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-white font-mono">
                        Rp {{ number_format($summary['total_rental'], 0, ',', '.') }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Dari {{ $summary['total_transactions'] }} transaksi sewa</p>
            </div>

            <!-- Total Denda (Terlambat & Kerusakan) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Denda Masuk</span>
                    <span class="p-1.5 rounded-lg bg-amber-500/10 text-amber-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-amber-400 font-mono">
                        Rp {{ number_format($summary['total_late_fee'] + $summary['total_damage_fee'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="mt-1 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Terlambat: Rp {{ number_format($summary['total_late_fee'], 0, ',', '.') }}</span>
                    <span>Rusak: Rp {{ number_format($summary['total_damage_fee'], 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Deposit & Kas Masuk -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Deposit & Kas Masuk</span>
                    <span class="p-1.5 rounded-lg bg-cyan-500/10 text-cyan-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-cyan-300 font-mono">
                        Rp {{ number_format($summary['total_paid_received'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="mt-1 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Deposit: Rp {{ number_format($summary['total_deposit'], 0, ',', '.') }}</span>
                    <span>Refund: Rp {{ number_format($summary['total_deposit_refunded'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Rincian Transaksi Sewa & Keuangan</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Menampilkan seluruh data sewa aktif dan riwayat pada periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}.</p>
                </div>
                <span class="text-xs font-semibold text-slate-400 bg-slate-800 px-3 py-1 rounded-full">
                    Total {{ $rentals->total() }} Transaksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/70 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-4">Kode TRX</th>
                            <th class="py-3 px-4">Pelanggan</th>
                            <th class="py-3 px-4">Tgl Sewa</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Biaya Sewa</th>
                            <th class="py-3 px-4 text-right">Denda Terlambat</th>
                            <th class="py-3 px-4 text-right">Denda Kerusakan</th>
                            <th class="py-3 px-4 text-right">Total Tagihan</th>
                            <th class="py-3 px-4 text-right">Terbayar</th>
                            <th class="py-3 px-4 text-center">Metode</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($rentals as $rental)
                            @php
                                $totalTagihan = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;
                                $badgeClass = match($rental->status) {
                                    'menunggu_konfirmasi' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                    'dikonfirmasi' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                    'dipinjam' => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30',
                                    'dikembalikan' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                    'dibatalkan' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                                    default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                                };
                            @endphp
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-white">
                                    <a href="{{ route('rentals.show', $rental) }}" class="text-emerald-400 hover:underline">
                                        {{ $rental->code }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-200">
                                    {{ $rental->customer ? $rental->customer->name : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-400 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $rental->status)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-slate-300">
                                    Rp {{ number_format($rental->rental_total, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono {{ $rental->late_fee > 0 ? 'text-amber-400 font-bold' : 'text-slate-500' }}">
                                    Rp {{ number_format($rental->late_fee, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono {{ $rental->damage_fee > 0 ? 'text-rose-400 font-bold' : 'text-slate-500' }}">
                                    Rp {{ number_format($rental->damage_fee, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-400">
                                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-slate-200">
                                    Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $rental->payment_method === 'transfer' ? 'bg-indigo-500/20 text-indigo-300' : 'bg-slate-700 text-slate-300' }}">
                                        {{ $rental->payment_method === 'transfer' ? 'QRIS' : 'TUNAI' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('rentals.show', $rental) }}"
                                       class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-[11px] font-medium border border-slate-700 transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="py-8 text-center text-slate-500">
                                    Tidak ada data transaksi pada periode tanggal yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($rentals->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>

        <!-- Ringkasan & Rincian Penjualan Barang (Beli Putus) -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                        <span>Pendapatan Penjualan Barang (Beli Putus)</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Rekap penjualan Jas Hujan, Hand Warmer, Emergency Blanket, dan Baterai pada periode ini.</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-xs text-slate-400 block">Total Omzet Penjualan ({{ $summary['total_sales_count'] ?? 0 }} transaksi)</span>
                    <span class="text-lg font-extrabold font-mono text-amber-400">
                        Rp {{ number_format($summary['total_sales'] ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/70 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Pembeli</th>
                            <th class="py-3 px-4">Item Terjual</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-center">Metode</th>
                            <th class="py-3 px-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($salesList ?? [] as $sale)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3 px-4 font-mono font-bold text-amber-400">
                                    <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->code }}</a>
                                </td>
                                <td class="py-3 px-4 text-white font-medium">{{ $sale->buyer_name }}</td>
                                <td class="py-3 px-4">
                                    @foreach($sale->items as $si)
                                        <div>{{ $si->item?->name }} &times; {{ $si->quantity }}</div>
                                    @endforeach
                                </td>
                                <td class="py-3 px-4 text-slate-400">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $sale->payment_method === 'transfer' ? 'bg-indigo-500/20 text-indigo-300' : 'bg-slate-700 text-slate-300' }}">
                                        {{ $sale->payment_method === 'transfer' ? 'QRIS' : 'TUNAI' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-emerald-400">
                                    Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-500">
                                    Belum ada transaksi penjualan barang selesai pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
