<x-app-layout>
    <x-slot name="title">Checkout Gabungan Berhasil - Sagara Outdoor</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Checkout Gabungan Berhasil!</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Pesanan sewa alat dan pembelian barang Anda telah tercatat secara bersamaan dalam sistem kami.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('catalog.index') }}"
                   class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                    Kembali ke Katalog
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($rental)
                <div class="bg-slate-900/90 border border-emerald-500/30 rounded-2xl p-6 shadow-xl flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                Transaksi Sewa Alat
                            </span>
                            <span class="font-mono text-xs font-bold text-emerald-400">{{ $rental->code }}</span>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Jadwal Sewa</p>
                            <p class="text-sm font-bold text-white">
                                {{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y') }}
                            </p>
                        </div>

                        <ul class="text-xs text-slate-300 space-y-1 border-t border-slate-800 pt-3">
                            @foreach($rental->items as $ri)
                                <li class="flex justify-between">
                                    <span>
                                        {{ $ri->item?->name }}
                                        @if($ri->selected_size)
                                            <span class="text-indigo-300">({{ $ri->selected_size }})</span>
                                        @endif
                                        &times; {{ $ri->quantity }}
                                    </span>
                                    <span class="font-mono">Rp {{ number_format($ri->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="border-t border-slate-800 pt-3 flex justify-between items-baseline">
                            <span class="text-xs font-bold text-slate-300">Total Biaya Sewa</span>
                            <span class="text-lg font-extrabold font-mono text-emerald-400">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <a href="{{ route('my.bookings.show', $rental) }}"
                           class="py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold text-center border border-slate-700 transition">
                            Detail Sewa
                        </a>
                        <a href="{{ route('my.bookings.receipt', $rental) }}"
                           target="_blank"
                           class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold text-center transition">
                            Bukti Booking
                        </a>
                    </div>
                </div>
            @endif

            @if($sale)
                <div class="bg-slate-900/90 border border-amber-500/30 rounded-2xl p-6 shadow-xl flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                Transaksi Pembelian Barang
                            </span>
                            <span class="font-mono text-xs font-bold text-amber-400">{{ $sale->code }}</span>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Pembeli</p>
                            <p class="text-sm font-bold text-white">{{ $sale->buyer_name }} ({{ $sale->payment_method_label }})</p>
                        </div>

                        <ul class="text-xs text-slate-300 space-y-1 border-t border-slate-800 pt-3">
                            @foreach($sale->items as $si)
                                <li class="flex justify-between">
                                    <span>
                                        {{ $si->item?->name }}
                                        @if($si->selected_size)
                                            <span class="text-indigo-300">({{ $si->selected_size }})</span>
                                        @endif
                                        &times; {{ $si->quantity }} pcs
                                    </span>
                                    <span class="font-mono">Rp {{ number_format($si->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="border-t border-slate-800 pt-3 flex justify-between items-baseline">
                            <span class="text-xs font-bold text-slate-300">Total Pembelian Barang</span>
                            <span class="text-lg font-extrabold font-mono text-amber-400">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('my.purchases.show', $sale) }}"
                           class="block w-full py-2.5 px-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold text-center transition">
                            Lihat Nota Pembelian
                        </a>
                    </div>
                </div>
            @endif
        </div>

        @if($rental && $sale)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs uppercase font-bold text-slate-400">Total Tagihan Gabungan (Sewa + Beli)</span>
                    <p class="text-2xl font-extrabold font-mono text-white mt-0.5">
                        Rp {{ number_format((float) $rental->rental_total + (float) $sale->total_amount, 0, ',', '.') }}
                    </p>
                </div>
                <a href="{{ route('my.bookings.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition text-center">
                    Ke Riwayat Booking Saya
                </a>
            </div>
        @endif

        @php
            $usesQris = ($rental && $rental->payment_method === 'transfer') || ($sale && $sale->payment_method === 'transfer');
            $combinedBill = ($rental ? (float) $rental->rental_total : 0) + ($sale ? (float) $sale->total_amount : 0);
        @endphp
        @if($usesQris && $combinedBill > 0)
            <x-qris-payment-box :amount="$combinedBill" title="Scan QRIS Resmi untuk Pembayaran Langsung" />
        @endif
    </div>
</x-app-layout>
