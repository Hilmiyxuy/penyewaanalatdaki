<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                    Transaksi Penyewaan Alat
                </h2>
                <p class="text-sm text-slate-400 mt-1">Kelola reservasi sewa alat, pemantauan status booking, serah terima, dan pengembalian.</p>
            </div>
            <a href="{{ route('rentals.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-semibold text-sm text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Booking Baru
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Status Filter Tabs / Metrics -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('rentals.index', ['status' => 'dipinjam']) }}"
               class="p-4 rounded-2xl bg-slate-900 border {{ $status === 'dipinjam' ? 'border-cyan-500/80 bg-cyan-950/20' : 'border-slate-800' }} hover:border-cyan-500/50 transition">
                <p class="text-xs uppercase font-bold text-cyan-400">Sedang Disewa (Aktif)</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $countActive }}</p>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Alat dibawa pendaki</span>
            </a>

            <a href="{{ route('rentals.index', ['status' => 'dikonfirmasi']) }}"
               class="p-4 rounded-2xl bg-slate-900 border {{ $status === 'dikonfirmasi' ? 'border-amber-500/80 bg-amber-950/20' : 'border-slate-800' }} hover:border-amber-500/50 transition">
                <p class="text-xs uppercase font-bold text-amber-400">Dikonfirmasi (Siap Ambil)</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $countConfirmed }}</p>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Booking telah disetujui</span>
            </a>

            <a href="{{ route('rentals.index', ['status' => 'menunggu_konfirmasi']) }}"
               class="p-4 rounded-2xl bg-slate-900 border {{ $status === 'menunggu_konfirmasi' ? 'border-indigo-500/80 bg-indigo-950/20' : 'border-slate-800' }} hover:border-indigo-500/50 transition">
                <p class="text-xs uppercase font-bold text-indigo-400">Menunggu Verifikasi</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $countPending }}</p>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Booking baru belum DP</span>
            </a>

            <a href="{{ route('rentals.index', ['status' => 'dikembalikan']) }}"
               class="p-4 rounded-2xl bg-slate-900 border {{ $status === 'dikembalikan' ? 'border-emerald-500/80 bg-emerald-950/20' : 'border-slate-800' }} hover:border-emerald-500/50 transition">
                <p class="text-xs uppercase font-bold text-emerald-400">Selesai Dikembalikan</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $countReturned }}</p>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Transaksi selesai</span>
            </a>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('rentals.index') }}" class="w-full flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:w-80">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kode TRX, nama, atau no. HP..."
                           class="w-full pl-10 pr-4 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>

                <div class="w-full sm:w-52">
                    <select name="status"
                            onchange="this.form.submit()"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Status Transaksi</option>
                        <option value="menunggu_konfirmasi" {{ $status === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="dikonfirmasi" {{ $status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="dipinjam" {{ $status === 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                        <option value="dikembalikan" {{ $status === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="w-full sm:w-48">
                    <input type="date"
                           name="date"
                           value="{{ $date }}"
                           onchange="this.form.submit()"
                           class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                           title="Filter tanggal aktif sewa">
                </div>

                @if($search || $status || $date)
                    <a href="{{ route('rentals.index') }}"
                       class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 transition">
                        Reset
                    </a>
                @endif
            </form>

            <span class="text-xs text-slate-400 shrink-0">Total {{ $rentals->total() }} transaksi</span>
        </div>

        <!-- Rentals Table -->
        <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Kode Sewa & Pelanggan</th>
                            <th class="px-6 py-4">Jadwal Sewa</th>
                            <th class="px-6 py-4">Alat Disewa</th>
                            <th class="px-6 py-4">Biaya & Pembayaran</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($rentals as $rental)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('rentals.show', $rental) }}"
                                               class="font-mono font-bold text-white hover:text-emerald-400 transition text-sm">
                                                {{ $rental->code }}
                                            </a>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-200">{{ $rental->customer->name }}</span>
                                            <span class="text-xs text-slate-500 font-mono">({{ $rental->customer->phone }})</span>
                                            @if($rental->customer?->isEligibleForBonus())
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40"
                                                      title="Pelanggan Loyal: Target 10x booking tercapai (Siap Diberi Bonus)">
                                                    🎁 {{ $rental->customer->currentCycleBookings() }}/10 (Bonus)
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-white text-xs">
                                        @indoDate($rental->start_date) &ndash; @indoDate($rental->end_date)
                                    </p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        Durasi: {{ $rental->duration() }} hari
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1 max-w-xs">
                                        @foreach($rental->items->take(3) as $ri)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-slate-800 text-slate-300 border border-slate-700">
                                                {{ $ri->quantity }}x {{ $ri->item->name ?? 'Alat' }}
                                            </span>
                                        @endforeach
                                        @if($rental->items->count() > 3)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] bg-slate-800 text-slate-400">
                                                +{{ $rental->items->count() - 3 }} lagi
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $totalBill = (float)$rental->rental_total + (float)$rental->late_fee + (float)$rental->damage_fee;
                                        $balance = $totalBill - (float)$rental->paid_amount;
                                    @endphp
                                    <p class="font-bold text-emerald-400 text-sm">@rupiah($totalBill)</p>
                                    <div class="mt-1">
                                        @if($balance <= 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                                Kurang @rupiah($balance)
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($rental->status === 'menunggu_konfirmasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                            Menunggu
                                        </span>
                                    @elseif($rental->status === 'dikonfirmasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Dikonfirmasi
                                        </span>
                                    @elseif($rental->status === 'dipinjam')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                                            Dipinjam
                                        </span>
                                    @elseif($rental->status === 'dikembalikan')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Dikembalikan
                                        </span>
                                    @elseif($rental->status === 'dibatalkan')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center space-x-2">
                                        @if($rental->status === 'menunggu_konfirmasi')
                                            <form method="POST" action="{{ route('rentals.confirm', $rental) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-500 transition">
                                                    Konfirmasi
                                                </button>
                                            </form>
                                        @elseif($rental->status === 'dikonfirmasi')
                                            <a href="{{ route('rentals.pickup', $rental) }}"
                                               class="px-2.5 py-1 rounded-lg text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-500 transition">
                                                Ambil Barang
                                            </a>
                                        @elseif($rental->status === 'dipinjam')
                                            <a href="{{ route('rentals.return', $rental) }}"
                                               class="px-2.5 py-1 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 transition">
                                                Kembalikan
                                            </a>
                                        @endif

                                        <a href="{{ route('rentals.show', $rental) }}"
                                           class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition"
                                           title="Detail Transaksi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="font-medium text-slate-300">Belum ada transaksi sewa yang sesuai filter</p>
                                    <p class="text-xs text-slate-500 mt-1">Buat booking sewa baru untuk memulai transaksi penyewaan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (optimized for counter staff on phones) -->
            <div class="block md:hidden divide-y divide-slate-800">
                @forelse($rentals as $rental)
                    @php
                        $totalBill = (float)$rental->rental_total + (float)$rental->late_fee + (float)$rental->damage_fee;
                        $balance = $totalBill - (float)$rental->paid_amount;
                        $duration = $rental->duration();
                    @endphp
                    <div class="p-4 space-y-3 hover:bg-slate-800/30 transition">
                        <!-- Top: Code & Status -->
                        <div class="flex items-center justify-between">
                            <a href="{{ route('rentals.show', $rental) }}" class="font-mono font-bold text-white text-sm hover:text-emerald-400 transition flex items-center gap-1.5">
                                <span>{{ $rental->code }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                            @if($rental->status === 'menunggu_konfirmasi')
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                    Menunggu
                                </span>
                            @elseif($rental->status === 'dikonfirmasi')
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    Dikonfirmasi
                                </span>
                            @elseif($rental->status === 'dipinjam')
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                                    Dipinjam
                                </span>
                            @elseif($rental->status === 'dikembalikan')
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    Dikembalikan
                                </span>
                            @elseif($rental->status === 'dibatalkan')
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                    Dibatalkan
                                </span>
                            @endif
                        </div>

                        <!-- Customer Info with 1-tap WhatsApp -->
                        <div class="flex items-center justify-between text-xs">
                            <div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="font-semibold text-slate-200">{{ $rental->customer->name }}</span>
                                    @if($rental->customer?->isEligibleForBonus())
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                            🎁 Bonus
                                        </span>
                                    @endif
                                </div>
                                <span class="text-slate-400 block font-mono text-[11px]">{{ $rental->customer->phone }}</span>
                            </div>
                            <a href="{{ \App\Support\Format::waLink($rental->customer->phone, 'Halo ' . $rental->customer->name . ', mengenai sewa ' . $rental->code . ':') }}"
                               target="_blank"
                               class="inline-flex items-center px-2 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[11px] font-medium hover:bg-emerald-500/20 transition">
                                <span class="mr-1">WA</span> &rarr;
                            </a>
                        </div>

                        <!-- Schedule & Items -->
                        <div class="bg-slate-800/50 rounded-xl p-2.5 text-xs space-y-1.5 border border-slate-800">
                            <div class="flex justify-between text-slate-300">
                                <span class="text-slate-400">Jadwal:</span>
                                <span>@indoDate($rental->start_date) - @indoDate($rental->end_date) ({{ $duration }} hr)</span>
                            </div>
                            <div class="flex flex-wrap gap-1 pt-1 border-t border-slate-700/50">
                                @foreach($rental->items->take(4) as $ri)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] bg-slate-900 text-slate-300 border border-slate-700">
                                        {{ $ri->quantity }}x {{ $ri->item->name ?? 'Alat' }}
                                    </span>
                                @endforeach
                                @if($rental->items->count() > 4)
                                    <span class="text-[10px] text-slate-400 self-center">+{{ $rental->items->count() - 4 }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Cost & Status -->
                        <div class="flex items-center justify-between text-xs pt-1">
                            <div>
                                <span class="text-slate-400 text-[11px]">Total Tagihan:</span>
                                <span class="font-bold text-emerald-400 block text-sm">@rupiah($totalBill)</span>
                            </div>
                            <div>
                                @if($balance <= 0)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Lunas
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                        Kurang @rupiah($balance)
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons on Mobile -->
                        <div class="pt-2 flex items-center gap-2">
                            @if($rental->status === 'menunggu_konfirmasi')
                                <form method="POST" action="{{ route('rentals.confirm', $rental) }}" class="flex-1">
                                    @csrf
                                    <button type="submit"
                                            class="w-full py-2 rounded-xl text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-500 text-center transition">
                                        Konfirmasi Booking
                                    </button>
                                </form>
                            @elseif($rental->status === 'dikonfirmasi')
                                <a href="{{ route('rentals.pickup', $rental) }}"
                                   class="flex-1 py-2 rounded-xl text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-500 text-center transition">
                                    Ambil Barang
                                </a>
                            @elseif($rental->status === 'dipinjam')
                                <a href="{{ route('rentals.return', $rental) }}"
                                   class="flex-1 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 text-center transition">
                                    Proses Pengembalian
                                </a>
                            @endif

                            <a href="{{ route('rentals.show', $rental) }}"
                               class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-center transition">
                                Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400">
                        <p class="font-medium text-slate-300 text-sm">Belum ada transaksi sewa</p>
                        <p class="text-xs text-slate-500 mt-1">Buat booking sewa baru untuk memulai.</p>
                    </div>
                @endforelse
            </div>

            @if($rentals->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
