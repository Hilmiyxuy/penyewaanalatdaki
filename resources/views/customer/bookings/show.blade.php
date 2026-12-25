<x-app-layout>
    <x-slot name="title">Detail Booking {{ $rental->code }} - Sagara Outdoor</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-3 mb-1">
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-md bg-slate-800 text-emerald-400 border border-emerald-500/30">
                        {{ $rental->code }}
                    </span>
                    @php
                        $statusBadge = match($rental->status) {
                            'menunggu_konfirmasi' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                            'dikonfirmasi' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                            'dipinjam' => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30',
                            'dikembalikan' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                            'dibatalkan' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                            default => 'bg-slate-700 text-slate-300 border-slate-600',
                        };
                        $statusLabel = match($rental->status) {
                            'menunggu_konfirmasi' => 'Menunggu Konfirmasi Staf',
                            'dikonfirmasi' => 'Dikonfirmasi (DP Diterima)',
                            'dipinjam' => 'Barang Sedang Dipinjam',
                            'dikembalikan' => 'Selesai / Dikembalikan',
                            'dibatalkan' => 'Booking Dibatalkan',
                            default => ucfirst($rental->status),
                        };
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusBadge }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                    Detail Pemesanan Sewa Perlengkapan
                </h2>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('my.bookings.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Daftar Booking
                </a>

                <a href="{{ route('my.bookings.receipt', $rental) }}"
                   target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition shadow">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Bukti Booking
                </a>

                <a href="{{ route('my.bookings.receipt', ['rental' => $rental, 'pdf' => 1]) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-300 bg-emerald-950/40 hover:bg-emerald-900/60 border border-emerald-500/30 transition shadow">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh PDF
                </a>

                <a href="{{ $whatsappShopUrl }}"
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 shadow-lg shadow-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                    </svg>
                    Konfirmasi via WhatsApp
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $duration = $rental->duration();
    @endphp

    <div class="py-6 space-y-6">
        <!-- Status Progression Bar -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Progres Status Transaksi</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                <!-- 1. Menunggu Konfirmasi -->
                <div class="p-3.5 rounded-xl border {{ in_array($rental->status, ['menunggu_konfirmasi', 'dikonfirmasi', 'dipinjam', 'dikembalikan']) ? 'bg-emerald-950/30 border-emerald-500/30 text-emerald-300' : 'bg-slate-950 border-slate-800 text-slate-500' }}">
                    <span class="font-bold block text-sm">1. Booking Masuk</span>
                    <span class="text-[11px] opacity-80 mt-0.5 block">Verifikasi ketersediaan</span>
                </div>

                <!-- 2. Dikonfirmasi -->
                <div class="p-3.5 rounded-xl border {{ in_array($rental->status, ['dikonfirmasi', 'dipinjam', 'dikembalikan']) ? 'bg-emerald-950/30 border-emerald-500/30 text-emerald-300' : 'bg-slate-950 border-slate-800 text-slate-500' }}">
                    <span class="font-bold block text-sm">2. Dikonfirmasi</span>
                    <span class="text-[11px] opacity-80 mt-0.5 block">Stok terkunci &amp; DP masuk</span>
                </div>

                <!-- 3. Dipinjam -->
                <div class="p-3.5 rounded-xl border {{ in_array($rental->status, ['dipinjam', 'dikembalikan']) ? 'bg-emerald-950/30 border-emerald-500/30 text-emerald-300' : 'bg-slate-950 border-slate-800 text-slate-500' }}">
                    <span class="font-bold block text-sm">3. Serah Terima</span>
                    <span class="text-[11px] opacity-80 mt-0.5 block">Alat dibawa mendaki</span>
                </div>

                <!-- 4. Dikembalikan -->
                <div class="p-3.5 rounded-xl border {{ $rental->status === 'dikembalikan' ? 'bg-emerald-950/30 border-emerald-500/30 text-emerald-300' : ($rental->status === 'dibatalkan' ? 'bg-rose-950/30 border-rose-500/30 text-rose-300' : 'bg-slate-950 border-slate-800 text-slate-500') }}">
                    <span class="font-bold block text-sm">4. {{ $rental->status === 'dibatalkan' ? 'Dibatalkan' : 'Selesai' }}</span>
                    <span class="text-[11px] opacity-80 mt-0.5 block">{{ $rental->status === 'dibatalkan' ? 'Booking batal' : 'Alat kembali & dicek' }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Item Details & Dates -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Rental Schedule & Basecamp Info -->
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white mb-4 pb-3 border-b border-slate-800 flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                        <span>Informasi Jadwal &amp; Lokasi Pengambilan</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 bg-slate-950 rounded-xl border border-slate-800">
                            <span class="text-slate-400 block mb-1">Mulai Sewa (Jadwal Pengambilan):</span>
                            <span class="text-sm font-bold text-white block">
                                {{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('l, d F Y') }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-slate-950 rounded-xl border border-slate-800">
                            <span class="text-slate-400 block mb-1">Selesai Sewa (Batas Pengembalian):</span>
                            <span class="text-sm font-bold text-white block">
                                {{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('l, d F Y') }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-slate-950 rounded-xl border border-slate-800 sm:col-span-2">
                            <span class="text-slate-400 block mb-1">Lokasi Toko / Basecamp:</span>
                            <span class="text-sm font-semibold text-slate-200 block">
                                {{ $businessAddress }}
                            </span>
                            <span class="text-[11px] text-slate-400 block mt-1">
                                WhatsApp CS Toko: <strong class="text-emerald-400">{{ $businessPhone }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Rincian Peralatan -->
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                    <div class="p-5 pb-3 border-b border-slate-800 flex items-center justify-between">
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 inline-block"></span>
                            <span>Peralatan yang Disewa ({{ $rental->items->sum('quantity') }} Unit)</span>
                        </h3>
                        <span class="text-xs text-slate-400 font-mono">{{ $duration }} Hari Sewa</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-300">
                            <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/80 border-b border-slate-800">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Nama Alat</th>
                                    <th class="py-3 px-4 font-bold text-center">Jumlah</th>
                                    <th class="py-3 px-4 font-bold text-right">Tarif / Hari</th>
                                    <th class="py-3 px-4 font-bold text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/60 text-xs">
                                @foreach($rental->items as $item)
                                    <tr>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-white">{{ $item->item?->name ?? 'Alat' }}</div>
                                            <span class="font-mono text-[10px] text-slate-400">{{ $item->item?->code }}</span>
                                            @if($item->selected_size)
                                                <span class="ml-1.5 inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                                    Ukuran: {{ $item->selected_size }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-white">
                                            {{ $item->quantity }} unit
                                        </td>
                                        <td class="py-3 px-4 text-right font-mono text-slate-300">
                                            Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-right font-mono font-bold text-emerald-400">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Payment Summary & Actions -->
            <div class="space-y-6">
                <!-- Bukti Booking Voucher Card -->
                <div class="bg-gradient-to-br from-emerald-950/40 via-slate-900 to-slate-900 border border-emerald-500/30 rounded-2xl p-5 shadow-xl space-y-3">
                    <div class="flex items-center space-x-2 text-emerald-400">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-300">
                            Bukti Booking Resmi
                        </h3>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Tunjukkan bukti booking ini saat mengambil perlengkapan pendakian di basecamp kami.
                    </p>
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('my.bookings.receipt', $rental) }}"
                           target="_blank"
                           class="py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold text-center transition flex items-center justify-center space-x-1.5">
                            <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Lihat Bukti</span>
                        </a>
                        <a href="{{ route('my.bookings.receipt', ['rental' => $rental, 'pdf' => 1]) }}"
                           class="py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold text-center transition flex items-center justify-center space-x-1.5 shadow">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh PDF</span>
                        </a>
                    </div>
                </div>

                <!-- Payment Summary Box -->
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 pb-3 border-b border-slate-800">
                        Rincian Pembayaran
                    </h3>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-slate-300">
                            <span>Biaya Pokok Sewa:</span>
                            <span class="font-mono font-bold text-white">
                                Rp {{ number_format($rental->rental_total, 0, ',', '.') }}
                            </span>
                        </div>

                        @if($rental->late_fee > 0)
                            <div class="flex justify-between text-amber-400">
                                <span>Denda Keterlambatan:</span>
                                <span class="font-mono font-bold">
                                    + Rp {{ number_format($rental->late_fee, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        @if($rental->damage_fee > 0)
                            <div class="flex justify-between text-rose-400">
                                <span>Denda Kerusakan / Hilang:</span>
                                <span class="font-mono font-bold">
                                    + Rp {{ number_format($rental->damage_fee, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline text-sm">
                            <span class="font-bold text-white">Total Tagihan:</span>
                            <span class="text-xl font-extrabold text-emerald-400 font-mono">
                                Rp {{ number_format($rental->totalBill(), 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between text-xs text-slate-400 pt-2 border-t border-slate-800/60">
                            <span>Sudah Dibayar:</span>
                            <span class="font-mono font-semibold text-white">
                                Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between text-xs text-slate-300">
                            <span>Sisa Pembayaran:</span>
                            <span class="font-mono font-bold {{ $rental->remainingPayment() <= 0 ? 'text-emerald-400' : 'text-amber-400' }}">
                                {{ $rental->remainingPayment() <= 0 ? 'LUNAS' : 'Rp ' . number_format($rental->remainingPayment(), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Payment Method Pill -->
                    <div class="pt-3 border-t border-slate-800 space-y-3">
                        <div>
                            <span class="text-[11px] text-slate-400 block mb-1">Metode Pembayaran:</span>
                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-slate-800 text-slate-200 border border-slate-700 uppercase">
                                {{ $rental->payment_method === 'transfer' ? 'QRIS' : 'TUNAI' }}
                            </span>
                        </div>

                        @if($rental->payment_method === 'transfer' && $rental->remainingPayment() > 0 && $rental->status !== 'dibatalkan')
                            <x-qris-payment-box :amount="$rental->remainingPayment()" :compact="true" title="Bayar Langsung via QRIS" />
                        @endif
                    </div>

                    <!-- WhatsApp CTA -->
                    <div class="pt-3">
                        <a href="{{ $whatsappShopUrl }}"
                           target="_blank"
                           class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition flex items-center justify-center space-x-2 shadow-lg shadow-emerald-950/30">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                            <span>Chat Admin Toko via WhatsApp</span>
                        </a>
                    </div>

                    <!-- Cancel Button (Only if pending) -->
                    @if($rental->status === 'menunggu_konfirmasi')
                        <form method="POST"
                              action="{{ route('my.bookings.cancel', $rental) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan booking ini?')">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2 px-3 rounded-xl bg-rose-950/40 hover:bg-rose-900/50 text-rose-400 border border-rose-500/30 text-xs font-semibold transition">
                                Batalkan Booking Ini
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
