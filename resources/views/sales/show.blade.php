<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('sales.index') }}" class="hover:text-amber-400 transition">Penjualan Barang</a>
                    <span>/</span>
                    <span class="text-slate-300">{{ $sale->code }}</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white">
                    Detail Penjualan: {{ $sale->code }}
                </h2>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('sales.index') }}"
                   class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                    &larr; Kembali
                </a>

                @if($sale->status === 'menunggu_konfirmasi')
                    <form method="POST" action="{{ route('sales.confirm', $sale) }}">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow transition">
                            Konfirmasi Lunas
                        </button>
                    </form>
                @endif

                @if($sale->status !== 'dibatalkan')
                    <form method="POST" action="{{ route('sales.cancel', $sale) }}"
                          onsubmit="return confirm('Batalkan transaksi {{ $sale->code }} dan kembalikan stok ke inventaris?');">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 text-xs font-bold border border-rose-500/30 transition">
                            Batalkan &amp; Kembalikan Stok
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto space-y-6">
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-800">
                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400">Kode Penjualan</span>
                    <p class="text-xl font-extrabold font-mono text-amber-400">{{ $sale->code }}</p>
                    <p class="text-xs text-slate-400 mt-1">
                        Dicatat pada: {{ $sale->created_at->translatedFormat('d F Y, H:i') }}
                        oleh {{ $sale->creator?->name ?? 'Sistem' }}
                    </p>
                </div>

                @php
                    $badgeClass = match($sale->status) {
                        'menunggu_konfirmasi' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                        'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                        'dibatalkan' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                        default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                    };
                @endphp
                <div class="text-left sm:text-right">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                        {{ $sale->status_label }}
                    </span>
                    <p class="text-xs text-slate-400 mt-2">
                        Metode Bayar: <strong class="text-white">{{ $sale->payment_method_label }}</strong>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-slate-950/60 border border-slate-800 rounded-xl p-4">
                <div>
                    <span class="text-slate-400 block">Pembeli</span>
                    <span class="text-sm font-bold text-white">{{ $sale->buyer_name }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">No. WhatsApp</span>
                    <span class="text-sm font-bold text-white font-mono">{{ $sale->buyer_phone ?: '-' }}</span>
                </div>
            </div>

            <div class="overflow-x-auto border border-slate-800 rounded-xl">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/80 text-slate-400 uppercase text-[11px] border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-4">Barang</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-center">Qty</th>
                            <th class="py-3 px-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($sale->items as $si)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-white">{{ $si->item?->name ?? 'Barang' }}</span>
                                    <span class="block text-[11px] text-slate-400 font-mono">
                                        {{ $si->item?->code }}
                                        @if($si->selected_size || $si->item?->size)
                                            &bull; Ukuran: {{ $si->selected_size ?: $si->item->size }}
                                        @endif
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono">
                                    Rp {{ number_format($si->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-white">
                                    {{ $si->quantity }} pcs
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-amber-400">
                                    Rp {{ number_format($si->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-950/80 border-t border-slate-800">
                        <tr>
                            <td colspan="3" class="py-4 px-4 text-right font-bold text-white uppercase">Total Penjualan</td>
                            <td class="py-4 px-4 text-right text-lg font-extrabold font-mono text-amber-400">
                                Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($sale->status === 'menunggu_konfirmasi' && $sale->payment_method === 'transfer')
                <x-qris-payment-box :amount="$sale->total_amount" :compact="true" title="QRIS Pembayaran Pesanan" />
            @endif
        </div>
    </div>
</x-app-layout>
