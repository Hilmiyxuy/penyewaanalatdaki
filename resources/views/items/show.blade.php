<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('items.index') }}" class="hover:text-emerald-400 transition">Inventaris Alat</a>
                    <span>/</span>
                    <span class="text-slate-300">Detail Alat</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-slate-800 text-emerald-400 border border-slate-700">
                        {{ $item->code }}
                    </span>
                    <h2 class="text-2xl font-bold tracking-tight text-white">
                        {{ $item->name }}
                    </h2>
                </div>
            </div>
            <div class="flex items-center space-x-2.5">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('items.stock.index', $item) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-emerald-300 bg-emerald-500/10 border border-emerald-500/30 hover:bg-emerald-500/20 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10l8 4 8-4V7M4 7l8 4m0 0l8-4M12 11v10" />
                        </svg>
                        Penyesuaian Stok
                    </a>

                    <a href="{{ route('items.edit', $item) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-slate-200 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Alat
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Main Card Overview -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Photo & Basic Details -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-5">
                <div class="aspect-video sm:aspect-square w-full rounded-xl overflow-hidden bg-slate-800 border border-slate-700/80 flex items-center justify-center">
                    @if($item->photo_url)
                        <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center text-slate-500">
                            <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                            </svg>
                            <span class="text-xs">Foto belum diunggah</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <span class="text-xs uppercase font-semibold text-slate-400">Kategori</span>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-800 text-slate-200 border border-slate-700">
                            {{ $item->category->name }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <span class="text-xs uppercase font-semibold text-slate-400">Tipe Barang</span>
                        @if($item->isForSale())
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                Dijual (Beli Putus)
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                Alat Sewa Harian
                            </span>
                        @endif
                    </div>

                    @if($item->size)
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                            <span class="text-xs uppercase font-semibold text-slate-400">Ukuran Tersedia</span>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                {{ $item->size }}
                            </span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <span class="text-xs uppercase font-semibold text-slate-400">Status Operasional</span>
                        @if($item->is_active)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                Aktif Disewakan
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-700 text-slate-400">
                                Non-aktif
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <span class="text-xs uppercase font-semibold text-slate-400">Tarif Sewa Harian</span>
                        <span class="text-lg font-bold text-emerald-400">@rupiah($item->daily_price)</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase font-semibold text-slate-400">Nilai Penggantian / Denda</span>
                        <span class="text-sm font-semibold text-slate-300">@rupiah($item->replacement_value)</span>
                    </div>
                </div>

                @if($item->description)
                    <div class="pt-4 border-t border-slate-800">
                        <h4 class="text-xs uppercase font-bold tracking-wider text-slate-400 mb-1.5">Deskripsi / Spesifikasi:</h4>
                        <p class="text-xs text-slate-300 leading-relaxed whitespace-pre-line">{{ $item->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Right Column: Stock Breakdown & Statistics -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Stock Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-center">
                        <p class="text-xs uppercase font-bold text-emerald-400">Stok Siap Pakai</p>
                        <p class="text-3xl font-extrabold text-white mt-1">{{ $item->available_stock }}</p>
                        <span class="text-[11px] text-emerald-300/80 mt-1 block">Tersedia di konter</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-center">
                        <p class="text-xs uppercase font-bold text-cyan-400">Sedang Disewa</p>
                        <p class="text-3xl font-extrabold text-white mt-1">{{ $item->rented_stock }}</p>
                        <span class="text-[11px] text-cyan-300/80 mt-1 block">Dibawa penyewa</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-center">
                        <p class="text-xs uppercase font-bold text-rose-400">Rusak / Perbaikan</p>
                        <p class="text-3xl font-extrabold text-white mt-1">{{ $item->damaged_stock }}</p>
                        <span class="text-[11px] text-rose-300/80 mt-1 block">Tidak siap pakai</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-800/80 border border-slate-700 text-center">
                        <p class="text-xs uppercase font-bold text-slate-400">Total Dimiliki</p>
                        <p class="text-3xl font-extrabold text-white mt-1">{{ $item->total_stock }}</p>
                        <span class="text-[11px] text-slate-400 mt-1 block">Aset fisik total</span>
                    </div>
                </div>

                <!-- Usage Analytics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Kali Disewa</p>
                            <p class="text-2xl font-bold text-white mt-1">{{ $totalRentedTimes }} Kali Sewa</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Akumulasi Pendapatan</p>
                            <p class="text-2xl font-bold text-emerald-400 mt-1">@rupiah($totalRevenue)</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-teal-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Recent Rental Records Involving this item -->
                <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden">
                    <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                        <h3 class="font-bold text-white text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Riwayat Transaksi Terakhir Menggunakan Alat Ini
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300">
                            <thead class="bg-slate-800/60 font-semibold text-slate-400 border-b border-slate-800 uppercase">
                                <tr>
                                    <th class="px-5 py-3">Kode Sewa</th>
                                    <th class="px-5 py-3">Penyewa</th>
                                    <th class="px-5 py-3">Rentang Tanggal</th>
                                    <th class="px-5 py-3 text-center">Qty</th>
                                    <th class="px-5 py-3">Subtotal</th>
                                    <th class="px-5 py-3 text-center">Status Transaksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse($recentRentals as $rental)
                                    <tr class="hover:bg-slate-800/40">
                                        <td class="px-5 py-3 font-mono font-bold text-white">
                                            {{ $rental->rental_code }}
                                        </td>
                                        <td class="px-5 py-3 font-medium text-slate-200">
                                            {{ $rental->customer_name }}
                                        </td>
                                        <td class="px-5 py-3 text-slate-400">
                                            @indoDate($rental->start_date) &ndash; @indoDate($rental->end_date)
                                        </td>
                                        <td class="px-5 py-3 text-center font-semibold text-white">
                                            {{ $rental->quantity }} unit
                                        </td>
                                        <td class="px-5 py-3 font-semibold text-emerald-400">
                                            @rupiah($rental->subtotal)
                                        </td>
                                        <td class="px-5 py-3 text-center">
                                            @if($rental->status === 'dikembalikan')
                                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/20 text-emerald-300">
                                                    Dikembalikan
                                                </span>
                                            @elseif($rental->status === 'dipinjam')
                                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-cyan-500/20 text-cyan-300">
                                                    Dipinjam
                                                </span>
                                            @elseif($rental->status === 'dikonfirmasi')
                                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300">
                                                    Dikonfirmasi
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-700 text-slate-300">
                                                    {{ ucfirst($rental->status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                            Belum ada catatan transaksi sewa untuk alat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Stock Adjustments Trail Section -->
                <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden">
                    <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                        <h3 class="font-bold text-white text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Riwayat Penyesuaian Stok Terakhir
                        </h3>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('items.stock.index', $item) }}" class="text-xs font-semibold text-emerald-400 hover:underline">
                                Kelola Penyesuaian &rarr;
                            </a>
                        @endif
                    </div>

                    <div class="p-5">
                        <div class="space-y-3">
                            @forelse($item->stockAdjustments->take(5) as $adj)
                                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/60 border border-slate-700/60 text-xs">
                                    <div class="flex items-center space-x-3">
                                        @if($adj->type === 'tambah')
                                            <span class="p-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 font-bold">
                                                +{{ $adj->quantity }} Unit
                                            </span>
                                        @elseif($adj->type === 'kurang')
                                            <span class="p-1.5 rounded-lg bg-rose-500/20 text-rose-300 font-bold">
                                                -{{ $adj->quantity }} Unit
                                            </span>
                                        @elseif($adj->type === 'afkir')
                                            <span class="p-1.5 rounded-lg bg-red-500/20 text-red-300 font-bold">
                                                Afkir -{{ $adj->quantity }}
                                            </span>
                                        @else
                                            <span class="p-1.5 rounded-lg bg-teal-500/20 text-teal-300 font-bold">
                                                Selesai Perbaikan
                                            </span>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-white">{{ $adj->note ?? 'Penyesuaian stok' }}</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">Oleh: {{ $adj->user->name ?? 'Sistem' }}</p>
                                        </div>
                                    </div>
                                    <span class="text-slate-400 font-mono text-[11px]">
                                        @indoDate($adj->created_at, true)
                                    </span>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500 text-center py-4">Belum ada riwayat penyesuaian stok manual.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
