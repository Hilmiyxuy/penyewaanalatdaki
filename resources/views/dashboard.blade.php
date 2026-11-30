<x-app-layout>
    <x-slot name="title">Dasbor Operasional & Analisis</x-slot>

    <!-- Welcome Hero Banner -->
    <div class="mb-8 rounded-2xl bg-gradient-to-r from-emerald-950/60 via-slate-900/80 to-slate-900 border border-emerald-500/20 p-6 sm:p-8 backdrop-blur-xl relative overflow-hidden shadow-xl shadow-black/30">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-1/3 -top-10 w-48 h-48 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="flex items-center space-x-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ Auth::user()->role === 'admin' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/30' }}">
                        {{ Auth::user()->role === 'admin' ? 'Administrator / Pemilik Usaha' : 'Staf Konter Petugas Rental' }}
                    </span>
                    <span class="text-xs text-slate-400">&bull; {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-1 text-sm text-slate-300 max-w-2xl">
                    Sistem Informasi Manajemen Penyewaan & Pengelolaan Inventaris Alat Pendakian Gunung (Sagara Outdoor).
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('rentals.create') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold tracking-wide shadow-lg shadow-emerald-900/30 transition transform active:scale-95">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Booking Baru
                </a>
                <a href="{{ route('rentals.index') }}?status=dipinjam"
                   class="inline-flex items-center px-3.5 py-2.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                    <svg class="w-4 h-4 mr-1.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Sewa Aktif ({{ $metrics['active_rentals_count'] }})
                </a>
                <a href="{{ route('repairs.index') }}"
                   class="inline-flex items-center px-3.5 py-2.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-xs font-semibold transition">
                    <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Servis Alat ({{ $metrics['damaged_stock'] }})
                </a>
            </div>
        </div>
    </div>

    <!-- Metric Cards: Live Operational & Business Data -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Card 1: Inventaris Alat -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition duration-200 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Inventaris Alat</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-white">{{ $metrics['total_items'] }}</span>
                <span class="text-xs text-slate-400 ml-1">jenis alat</span>
            </div>
            <div class="mt-2 text-xs text-slate-400 flex items-center justify-between">
                <span>Stok total: <strong class="text-slate-200">{{ $metrics['total_stock'] }}</strong> unit</span>
                @if($metrics['damaged_stock'] > 0)
                    <span class="text-amber-400 font-semibold">{{ $metrics['damaged_stock'] }} rusak</span>
                @else
                    <span class="text-emerald-400">Semua siap</span>
                @endif
            </div>
        </div>

        <!-- Card 2: Alat Sedang Dipinjam -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sedang Dipinjam</span>
                <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-white">{{ $metrics['active_rented_units'] }}</span>
                <span class="text-xs text-slate-400 ml-1">unit alat di luar</span>
            </div>
            <div class="mt-2 text-xs text-slate-400 flex items-center justify-between">
                <span><strong class="text-cyan-300">{{ $metrics['active_rentals_count'] }}</strong> transaksi sewa aktif</span>
                <span class="text-slate-400">&bull; {{ $metrics['confirmed_bookings_count'] }} booking DP</span>
            </div>
        </div>

        <!-- Card 3: Operasional Hari Ini -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Operasional Hari Ini</span>
                <div class="w-10 h-10 rounded-xl bg-teal-500/10 border border-teal-500/20 flex items-center justify-center text-teal-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline space-x-3">
                <div>
                    <span class="text-3xl font-extrabold text-emerald-400">{{ $metrics['pickups_today_count'] }}</span>
                    <span class="text-xs text-slate-400 block mt-0.5">Ambil hari ini</span>
                </div>
                <div class="border-l border-slate-800 pl-3">
                    <span class="text-3xl font-extrabold text-amber-400">{{ $metrics['returns_today_count'] }}</span>
                    <span class="text-xs text-slate-400 block mt-0.5">Kembali s/d hari ini</span>
                </div>
            </div>
            <div class="mt-2 text-xs text-slate-400">
                <span>Pantau serah terima & pengembalian</span>
            </div>
        </div>

        <!-- Card 4: Pendapatan Bulan Ini (Khusus Admin) / Booking Pending (Staf) -->
        @if(Auth::user()->role === 'admin')
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pendapatan Bulan Ini</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-2xl sm:text-3xl font-extrabold text-emerald-400 font-mono">Rp {{ number_format($metrics['month_revenue'], 0, ',', '.') }}</span>
                </div>
                <div class="mt-2 text-xs flex items-center space-x-1.5">
                    @if($metrics['revenue_growth'] >= 0)
                        <span class="text-emerald-400 font-semibold flex items-center">
                            &uarr; +{{ $metrics['revenue_growth'] }}%
                        </span>
                    @else
                        <span class="text-rose-400 font-semibold flex items-center">
                            &darr; {{ $metrics['revenue_growth'] }}%
                        </span>
                    @endif
                    <span class="text-slate-400">vs bulan lalu</span>
                </div>
            </div>
        @else
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Verifikasi Booking</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-amber-400">{{ $metrics['pending_bookings_count'] }}</span>
                    <span class="text-xs text-slate-400 ml-1">menunggu konfirmasi</span>
                </div>
                <div class="mt-2 text-xs text-slate-400">
                    <a href="{{ route('rentals.index') }}?status=menunggu_konfirmasi" class="text-emerald-400 hover:underline">
                        Periksa antrean booking &rarr;
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content Section: Left 2 Cols (Recent Rentals) & Right 1 Col (Insights & Repairs) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- 6 Transaksi Terbaru -->
        <div class="lg:col-span-2 bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Transaksi Rental Terkini</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Daftar booking dan persewaan alat terbaru yang tercatat di sistem.</p>
                    </div>
                    <a href="{{ route('rentals.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/60 border-b border-slate-800">
                            <tr>
                                <th class="py-2.5 px-3">Kode TRX</th>
                                <th class="py-2.5 px-3">Penyewa</th>
                                <th class="py-2.5 px-3">Tanggal Sewa</th>
                                <th class="py-2.5 px-3">Status</th>
                                <th class="py-2.5 px-3 text-right">Total Tagihan</th>
                                <th class="py-2.5 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @forelse($recentRentals as $rental)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="py-3 px-3 font-mono font-bold text-white">
                                        <a href="{{ route('rentals.show', $rental) }}" class="text-emerald-400 hover:underline">
                                            {{ $rental->code }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="font-semibold text-slate-200">{{ $rental->customer ? $rental->customer->name : '-' }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-400">
                                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                                    </td>
                                    <td class="py-3 px-3">
                                        @php
                                            $badgeClass = match($rental->status) {
                                                'menunggu_konfirmasi' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                                'dikonfirmasi' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                                'dipinjam' => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30',
                                                'dikembalikan' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                                'dibatalkan' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                                                default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                                            };
                                            $label = match($rental->status) {
                                                'menunggu_konfirmasi' => 'Menunggu',
                                                'dikonfirmasi' => 'Dikonfirmasi',
                                                'dipinjam' => 'Dipinjam',
                                                'dikembalikan' => 'Kembali',
                                                'dibatalkan' => 'Batal',
                                                default => $rental->status,
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono font-semibold text-slate-200">
                                        Rp {{ number_format($rental->rental_total + $rental->late_fee + $rental->damage_fee, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <a href="{{ route('rentals.show', $rental) }}"
                                           class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-[11px] font-medium border border-slate-700 transition">
                                            Rincian
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-slate-500">Belum ada transaksi sewa tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Side: Business Insights & Repairs Queue -->
        <div class="space-y-6">
            <!-- Panel Insight Cerdas (Bagian 5.7) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <h3 class="text-sm font-bold text-white flex items-center space-x-2">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Insight Cerdas Operasional</span>
                    </h3>
                    <span class="text-[10px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded">Aturan Bisnis</span>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse(array_slice($insights, 0, 3) as $insight)
                        @php
                            $alertBg = match($insight['type']) {
                                'success' => 'bg-emerald-500/10 border-emerald-500/20 text-emerald-300',
                                'warning' => 'bg-amber-500/10 border-amber-500/20 text-amber-300',
                                'danger' => 'bg-rose-500/10 border-rose-500/20 text-rose-300',
                                default => 'bg-cyan-500/10 border-cyan-500/20 text-cyan-300',
                            };
                            $titleColor = match($insight['type']) {
                                'success' => 'text-emerald-400',
                                'warning' => 'text-amber-400',
                                'danger' => 'text-rose-400',
                                default => 'text-cyan-400',
                            };
                        @endphp
                        <div class="p-3 rounded-xl border {{ $alertBg }} text-xs">
                            <h4 class="font-bold {{ $titleColor }} mb-1">{{ $insight['title'] }}</h4>
                            <p class="text-slate-300 leading-relaxed text-[11px]">{{ $insight['message'] }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Belum ada catatan analitik.</p>
                    @endforelse
                </div>
            </div>

            <!-- Antrean Servis Alat Rusak -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <h3 class="text-sm font-bold text-white flex items-center space-x-2">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Perlu Diservis / Diperbaiki</span>
                    </h3>
                    <a href="{{ route('repairs.index') }}" class="text-[11px] text-amber-400 hover:underline">Kelola &rarr;</a>
                </div>

                <div class="mt-3 divide-y divide-slate-800/60">
                    @forelse($damagedItems as $dItem)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-semibold text-slate-200 block">{{ $dItem->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $dItem->code }} &bull; {{ $dItem->category ? $dItem->category->name : '-' }}</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                {{ $dItem->damaged_stock }} unit
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-3">Tidak ada alat yang rusak saat ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->role === 'admin' && $monthlyRevenue->isNotEmpty())
        <!-- Executive Revenue Preview Chart Section (Khusus Admin) -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg>
                        <span>Tren Pendapatan 6 Bulan Terakhir</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Komposisi pendapatan sewa, denda keterlambatan, dan denda kerusakan barang.</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('reports.finance') }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300 hover:text-white border border-slate-700 transition">
                        Laporan Keuangan
                    </a>
                    <a href="{{ route('reports.analytics') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white transition">
                        Analisis Data Lengkap &rarr;
                    </a>
                </div>
            </div>

            <div class="mt-6 h-64 relative">
                <canvas id="dashboardRevenueChart"></canvas>
            </div>
        </div>

        <!-- Chart.js Script via CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('dashboardRevenueChart').getContext('2d');

                const monthlyData = @json($monthlyRevenue);
                const labels = monthlyData.map(item => item.label);
                const sewaData = monthlyData.map(item => item.pendapatan_sewa);
                const dendaTerlambatData = monthlyData.map(item => item.denda_terlambat);
                const dendaKerusakanData = monthlyData.map(item => item.denda_kerusakan);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Pendapatan Sewa (Rp)',
                                data: sewaData,
                                backgroundColor: 'rgba(16, 185, 129, 0.85)',
                                borderColor: 'rgb(16, 185, 129)',
                                borderWidth: 1,
                                borderRadius: 6
                            },
                            {
                                label: 'Denda Terlambat (Rp)',
                                data: dendaTerlambatData,
                                backgroundColor: 'rgba(245, 158, 11, 0.85)',
                                borderColor: 'rgb(245, 158, 11)',
                                borderWidth: 1,
                                borderRadius: 6
                            },
                            {
                                label: 'Denda Kerusakan (Rp)',
                                data: dendaKerusakanData,
                                backgroundColor: 'rgba(239, 68, 68, 0.85)',
                                borderColor: 'rgb(239, 68, 68)',
                                borderWidth: 1,
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        scales: {
                            x: {
                                stacked: true,
                                grid: { color: 'rgba(51, 65, 85, 0.3)' },
                                ticks: { color: '#94a3b8' }
                            },
                            y: {
                                stacked: true,
                                grid: { color: 'rgba(51, 65, 85, 0.3)' },
                                ticks: {
                                    color: '#94a3b8',
                                    callback: function(val) {
                                        return 'Rp ' + (val / 1000).toLocaleString('id-ID') + 'k';
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                labels: { color: '#e2e8f0', font: { size: 11 } }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': Rp ' + Number(context.raw).toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
