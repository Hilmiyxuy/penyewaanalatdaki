<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Penjualan Barang (Beli Putus)</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola penjualan perlengkapan habis pakai (Jas Hujan, Hand Warmer, Emergency Blanket, Baterai).
                </p>
            </div>

            <a href="{{ route('sales.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow-lg shadow-amber-900/30 transition">
                + Catat Penjualan Baru
            </a>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        <!-- Ringkasan Cepat -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                <p class="text-xs uppercase font-bold text-amber-400">Menunggu Konfirmasi</p>
                <p class="text-2xl font-extrabold text-white mt-1">{{ $countPending }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Pesanan online belum dibayar</p>
            </div>
            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                <p class="text-xs uppercase font-bold text-emerald-400">Penjualan Selesai</p>
                <p class="text-2xl font-extrabold text-white mt-1">{{ $countCompleted }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Transaksi lunas terjual</p>
            </div>
            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                <p class="text-xs uppercase font-bold text-cyan-400">Total Omzet Penjualan</p>
                <p class="text-2xl font-extrabold text-emerald-400 font-mono mt-1">
                    Rp {{ number_format($totalSalesRevenue, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">Dari barang dijual</p>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4">
            <form method="GET" action="{{ route('sales.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari kode penjualan, nama pembeli, atau no HP..."
                       class="flex-1 bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-white focus:ring-amber-500 focus:border-amber-500">

                <select name="status"
                        onchange="this.form.submit()"
                        class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-white focus:ring-amber-500 focus:border-amber-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu_konfirmasi" {{ $status === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai (Lunas)</option>
                    <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold transition">
                    Filter
                </button>
                @if($search || $status)
                    <a href="{{ route('sales.index') }}"
                       class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/70 border-b border-slate-800">
                        <tr>
                            <th class="py-3.5 px-4">Kode</th>
                            <th class="py-3.5 px-4">Pembeli</th>
                            <th class="py-3.5 px-4">Barang</th>
                            <th class="py-3.5 px-4">Tanggal</th>
                            <th class="py-3.5 px-4">Metode</th>
                            <th class="py-3.5 px-4 text-right">Total</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($sales as $sale)
                            @php
                                $badgeClass = match($sale->status) {
                                    'menunggu_konfirmasi' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                    'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                    'dibatalkan' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                                    default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                                };
                            @endphp
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-amber-400">
                                    <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->code }}</a>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-semibold text-white block">{{ $sale->buyer_name }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $sale->buyer_phone ?: '-' }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @foreach($sale->items as $si)
                                        <div>{{ $si->item?->name }} <span class="text-slate-400">&times; {{ $si->quantity }}</span></div>
                                    @endforeach
                                </td>
                                <td class="py-3.5 px-4 text-slate-400 whitespace-nowrap">
                                    {{ $sale->created_at->translatedFormat('d M Y H:i') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $sale->payment_method === 'transfer' ? 'bg-indigo-500/20 text-indigo-300' : 'bg-slate-700 text-slate-200' }}">
                                        {{ $sale->payment_method === 'transfer' ? 'QRIS' : 'TUNAI' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-400">
                                    Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                        {{ $sale->status_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('sales.show', $sale) }}"
                                       class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[11px] font-semibold border border-slate-700 transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-500">
                                    Belum ada transaksi penjualan barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($sales->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $sales->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
