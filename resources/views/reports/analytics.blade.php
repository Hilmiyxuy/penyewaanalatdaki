<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Dasbor Analisis Deskriptif &amp; Wawasan Bisnis</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Visualisasi data analitik inventaris, tren omzet bulanan, pola hari ramai, dan tingkat utilisasi alat pendakian.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('reports.finance') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold shadow transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Lihat Laporan Keuangan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-8">
        <!-- Panel Rekomendasi Cerdas Berbasis Aturan (Rule-Based Insights) -->
        <div class="rounded-2xl bg-gradient-to-r from-slate-900 via-slate-900 to-emerald-950/40 border border-slate-800 p-6 shadow-xl">
            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white">Panel Rekomendasi &amp; Wawasan Bisnis</h3>
                        <p class="text-xs text-slate-400">Deteksi pola data otomatis berbasis aturan bisnis Bagian 5.7</p>
                    </div>
                </div>
                <span class="text-xs bg-slate-800 text-slate-300 px-3 py-1 rounded-full font-mono">
                    {{ count($insights) }} Rekomendasi Aktif
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                @foreach($insights as $insight)
                    @php
                        $cardBg = match($insight['type']) {
                            'success' => 'bg-emerald-950/30 border-emerald-500/20 text-emerald-300',
                            'warning' => 'bg-amber-950/30 border-amber-500/20 text-amber-300',
                            'danger' => 'bg-rose-950/30 border-rose-500/20 text-rose-300',
                            default => 'bg-cyan-950/30 border-cyan-500/20 text-cyan-300',
                        };
                        $badgeTitle = match($insight['type']) {
                            'success' => 'text-emerald-400',
                            'warning' => 'text-amber-400',
                            'danger' => 'text-rose-400',
                            default => 'text-cyan-400',
                        };
                    @endphp
                    <div class="p-4 rounded-xl border {{ $cardBg }} flex flex-col justify-between">
                        <div>
                            <h4 class="text-xs font-bold {{ $badgeTitle }} mb-1.5 leading-snug">{{ $insight['title'] }}</h4>
                            <p class="text-[11px] text-slate-300 leading-relaxed">{{ $insight['message'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Charts Row 1: Pendapatan Bulanan & Pendapatan Kategori -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Grafik 1: Tren Pendapatan Bulanan (2/3 width) -->
            <div class="lg:col-span-2 bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                            <span>Tren Pendapatan 6 Bulan Terakhir</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Pendapatan sewa pokok vs denda (terlambat & rusak)</p>
                    </div>
                    <span class="text-xs text-slate-400 font-mono">Bulan Mei - Okt 2026</span>
                </div>

                <div class="mt-6 h-72 relative">
                    <canvas id="monthlyRevenueChart"></canvas>
                </div>
            </div>

            <!-- Grafik 2: Pendapatan per Kategori Alat (1/3 width) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="pb-4 border-b border-slate-800">
                    <h3 class="text-base font-bold text-white flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-teal-400 inline-block"></span>
                        <span>Kontribusi Omzet per Kategori</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Distribusi persentase pendapatan sewa</p>
                </div>

                <div class="mt-6 h-56 relative flex items-center justify-center">
                    <canvas id="categoryPieChart"></canvas>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-800/80 divide-y divide-slate-800/50 max-h-36 overflow-y-auto custom-scrollbar text-xs">
                    @foreach($categoryRevenue as $cat)
                        <div class="py-1.5 flex items-center justify-between text-[11px]">
                            <span class="text-slate-300">{{ $cat['kategori'] }}</span>
                            <span class="font-mono text-emerald-400 font-semibold">{{ $cat['persentase'] }}% (Rp {{ number_format($cat['pendapatan'], 0, ',', '.') }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Charts Row 2: Top 10 Alat Terlaris & Pola Hari Ramai -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Grafik 3: Top 10 Alat Terlaris -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-cyan-400 inline-block"></span>
                            <span>Top 10 Alat Terlaris (Kuantitas Sewa)</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Berdasarkan total unit yang tersewa</p>
                    </div>
                </div>

                <div class="mt-6 h-72 relative">
                    <canvas id="topItemsChart"></canvas>
                </div>
            </div>

            <!-- Grafik 4: Pola Hari Ramai (Peminjaman Alat) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-indigo-400 inline-block"></span>
                            <span>Pola Hari Ramai (Distribusi Pengambilan)</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Jumlah transaksi sewa menurut hari dalam seminggu</p>
                    </div>
                </div>

                <div class="mt-6 h-72 relative">
                    <canvas id="busyDaysChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Table Row: Tingkat Utilisasi & Frekuensi Kerusakan & Pelanggan Loyal -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Tabel 1: Utilisasi Alat -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="pb-3 border-b border-slate-800">
                    <h3 class="text-sm font-bold text-white flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>Tingkat Utilisasi Alat (60 Hari)</span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">% hari sewa terhadap kapasitas unit fisik</p>
                </div>

                <div class="mt-3 divide-y divide-slate-800/60 max-h-80 overflow-y-auto custom-scrollbar">
                    @forelse($utilizationRates->take(7) as $util)
                        <div class="py-2.5">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-200 truncate max-w-[160px]">{{ $util['name'] }}</span>
                                <span class="font-mono font-bold text-emerald-400">{{ $util['utilization_rate'] }}%</span>
                            </div>
                            <div class="w-full bg-slate-950 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ min(100, $util['utilization_rate']) }}%"></div>
                            </div>
                            <span class="text-[10px] text-slate-500 mt-0.5 block">
                                {{ $util['rented_unit_days'] }} / {{ $util['max_capacity_unit_days'] }} unit-hari &bull; Stok: {{ $util['total_stock'] }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Belum ada data utilisasi.</p>
                    @endforelse
                </div>
            </div>

            <!-- Tabel 2: Frekuensi Kerusakan Alat -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="pb-3 border-b border-slate-800">
                    <h3 class="text-sm font-bold text-white flex items-center space-x-2">
                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Frekuensi Kerusakan Alat</span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Alat yang paling sering mengalami kerusakan/hilang</p>
                </div>

                <div class="mt-3 divide-y divide-slate-800/60 max-h-80 overflow-y-auto custom-scrollbar">
                    @forelse($damageFrequency as $df)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-semibold text-slate-200 block truncate max-w-[150px]">{{ $df->name }}</span>
                                <span class="text-[10px] text-slate-400">
                                    Ringan: {{ $df->rusak_ringan }} | Berat: {{ $df->rusak_berat }} | Hilang: {{ $df->hilang }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                    {{ $df->kali_rusak }}x
                                </span>
                                <span class="text-[10px] text-slate-400 block mt-0.5 font-mono">
                                    Rp {{ number_format($df->total_denda_kerusakan, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Belum ada riwayat kerusakan barang.</p>
                    @endforelse
                </div>
            </div>

            <!-- Tabel 3: Pelanggan Paling Sering Menyewa -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6">
                <div class="pb-3 border-b border-slate-800">
                    <h3 class="text-sm font-bold text-white flex items-center space-x-2">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Pelanggan Paling Loyal</span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Frekuensi sewa & kontribusi omzet tertinggi</p>
                </div>

                <div class="mt-3 divide-y divide-slate-800/60 max-h-80 overflow-y-auto custom-scrollbar">
                    @forelse($topCustomers as $customer)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-semibold text-slate-200 block truncate max-w-[150px]">{{ $customer->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $customer->phone }}</span>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                                    {{ $customer->total_sewa }}x sewa
                                </span>
                                <span class="text-[10px] text-emerald-400 block mt-0.5 font-mono font-semibold">
                                    Rp {{ number_format($customer->total_belanja, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Belum ada data pelanggan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Monthly Revenue Chart (Bar & Line Combo)
            const ctxMonthly = document.getElementById('monthlyRevenueChart').getContext('2d');
            const monthlyData = @json($monthlyRevenue);

            new Chart(ctxMonthly, {
                type: 'bar',
                data: {
                    labels: monthlyData.map(item => item.label),
                    datasets: [
                        {
                            label: 'Sewa Murni (Rp)',
                            data: monthlyData.map(item => item.pendapatan_sewa),
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderRadius: 6
                        },
                        {
                            label: 'Denda (Rp)',
                            data: monthlyData.map(item => item.denda_terlambat + item.denda_kerusakan),
                            backgroundColor: 'rgba(245, 158, 11, 0.85)',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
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
                                callback: val => 'Rp ' + (val / 1000).toLocaleString('id-ID') + 'k'
                            }
                        }
                    },
                    plugins: {
                        legend: { labels: { color: '#e2e8f0', font: { size: 11 } } },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.dataset.label + ': Rp ' + Number(ctx.raw).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });

            // 2. Category Pie Chart
            const ctxCategory = document.getElementById('categoryPieChart').getContext('2d');
            const categoryData = @json($categoryRevenue);

            new Chart(ctxCategory, {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(item => item.kategori),
                    datasets: [{
                        data: categoryData.map(item => item.pendapatan),
                        backgroundColor: [
                            '#10b981', '#06b6d4', '#3b82f6', '#8b5cf6',
                            '#f59e0b', '#ec4899', '#14b8a6', '#64748b'
                        ],
                        borderWidth: 2,
                        borderColor: '#0f172a'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.label + ': Rp ' + Number(ctx.raw).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });

            // 3. Top 10 Items Horizontal Bar Chart
            const ctxTopItems = document.getElementById('topItemsChart').getContext('2d');
            const topItemsData = @json($topItems);

            new Chart(ctxTopItems, {
                type: 'bar',
                data: {
                    labels: topItemsData.map(item => item.name),
                    datasets: [{
                        label: 'Total Unit Disewa',
                        data: topItemsData.map(item => item.total_disewa),
                        backgroundColor: 'rgba(6, 182, 212, 0.85)',
                        borderColor: 'rgb(6, 182, 212)',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { color: 'rgba(51, 65, 85, 0.3)' },
                            ticks: { color: '#94a3b8' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: '#e2e8f0', font: { size: 10 } }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // 4. Busy Days Bar Chart (Senin - Minggu)
            const ctxBusyDays = document.getElementById('busyDaysChart').getContext('2d');
            const busyDaysData = @json($busyDayPatterns);

            new Chart(ctxBusyDays, {
                type: 'bar',
                data: {
                    labels: busyDaysData.map(item => item.hari),
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: busyDaysData.map(item => item.jumlah_transaksi),
                        backgroundColor: busyDaysData.map(item => item.is_weekend ? 'rgba(245, 158, 11, 0.85)' : 'rgba(99, 102, 241, 0.85)'),
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { color: 'rgba(51, 65, 85, 0.3)' },
                            ticks: { color: '#94a3b8' }
                        },
                        y: {
                            grid: { color: 'rgba(51, 65, 85, 0.3)' },
                            ticks: { color: '#94a3b8', stepSize: 1 }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
</x-app-layout>
