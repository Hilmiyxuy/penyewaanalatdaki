@props([
    'amount' => null,
    'title' => 'Scan QRIS Sagara Outdoor',
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'p-4 rounded-2xl bg-slate-950/90 border border-emerald-500/40 shadow-lg space-y-3']) }}>
    <div class="flex items-center justify-between gap-2 border-b border-slate-800 pb-2.5">
        <div>
            <span class="block text-xs font-extrabold uppercase tracking-wider text-emerald-400">
                {{ $title }}
            </span>
            <span class="block text-[11px] text-slate-400">
                SAGARA OUTDOOR - SPORTING GOODS &bull; NMID: ID1026613041148
            </span>
        </div>
        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0">
            QRIS Resmi
        </span>
    </div>

    <div class="flex flex-col sm:flex-row items-center gap-4">
        <div class="bg-white p-2 rounded-xl border border-slate-200 shadow-md shrink-0 {{ $compact ? 'w-40' : 'w-52 sm:w-48' }}">
            <a href="{{ asset('images/qris-sagara.jpg') }}" target="_blank" title="Klik untuk memperbesar QRIS">
                <img src="{{ asset('images/qris-sagara.jpg') }}"
                     alt="QRIS Sagara Outdoor - Sporting Goods (NMID: ID1026613041148)"
                     class="w-full h-auto rounded-lg object-contain">
            </a>
        </div>

        <div class="flex-1 space-y-2.5 text-xs text-slate-300 text-center sm:text-left">
            @if(! is_null($amount))
                <div class="p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30">
                    <span class="block text-[10px] uppercase font-bold text-emerald-300">Nominal Pembayaran</span>
                    <span class="text-lg font-extrabold font-mono text-white">
                        Rp {{ number_format((float) $amount, 0, ',', '.') }}
                    </span>
                </div>
            @endif

            <p class="leading-relaxed text-slate-300">
                Scan langsung kode QR di samping menggunakan <strong>GoPay, OVO, DANA, ShopeePay, LinkAja, atau Mobile Banking</strong> apapun yang berlogo QRIS.
            </p>

            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
                <a href="{{ asset('images/qris-sagara.jpg') }}"
                   target="_blank"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-[11px] font-semibold transition">
                    Perbesar QRIS
                </a>
                <a href="{{ asset('images/qris-sagara.jpg') }}"
                   download="QRIS-Sagara-Outdoor.jpg"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-bold transition">
                    Simpan / Unduh QRIS
                </a>
            </div>
        </div>
    </div>
</div>
