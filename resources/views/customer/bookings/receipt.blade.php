<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Bukti Booking - {{ $rental->code }} - {{ $settings['business_name'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Theme Initialization (Prevent Flash) -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            }
        })();
    </script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: #0f172a !important;
                padding: 0 !important;
            }
            .receipt-card {
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                background: white !important;
                color: #0f172a !important;
            }
            .text-white {
                color: #0f172a !important;
            }
            .text-slate-400, .text-slate-300 {
                color: #475569 !important;
            }
            .bg-slate-900, .bg-slate-800, .bg-slate-950 {
                background-color: transparent !important;
            }
            .border-slate-800, .border-slate-700 {
                border-color: #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen py-8 px-4 sm:px-6">

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Floating Navigation & Action Bar (no-print) -->
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-4 rounded-2xl bg-slate-900/90 border border-slate-800 backdrop-blur shadow-lg">
            <div class="flex items-center space-x-3">
                <a href="{{ route('my.bookings.show', $rental) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Detail Booking
                </a>
                <span class="text-xs text-slate-400 font-mono hidden sm:inline">No. Booking: {{ $rental->code }}</span>
            </div>

            <div class="flex items-center space-x-2">
                <x-theme-toggle variant="button" />

                <button onclick="window.print()"
                        class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-1.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Bukti
                </button>

                <a href="{{ route('my.bookings.receipt', ['rental' => $rental, 'pdf' => 1]) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 shadow-md shadow-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>

        <!-- Sheet Bukti Booking Voucher -->
        <div class="receipt-card p-6 sm:p-10 rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl space-y-8">
            <!-- Header Usaha & Nomor Bukti -->
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6 pb-6 border-b border-slate-800">
                <div class="space-y-1">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $settings['business_name'] }}" class="h-12 w-auto object-contain">
                        <span class="text-2xl font-black tracking-tight text-white uppercase">{{ $settings['business_name'] }}</span>
                    </div>
                    <p class="text-xs text-slate-400 max-w-sm">{{ $settings['business_address'] }}</p>
                    <p class="text-xs text-emerald-400 font-mono">WhatsApp/CS: {{ $settings['business_phone'] }}</p>
                </div>

                <div class="text-left sm:text-right space-y-1">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        BUKTI BOOKING PENYEWAAN
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold font-mono text-white tracking-wider">{{ $rental->code }}</h1>
                    <p class="text-xs text-slate-400">
                        Tanggal Pemesanan: {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
            </div>

            <!-- Status Banner -->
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
                    'menunggu_konfirmasi' => 'Menunggu Konfirmasi Staf Konter',
                    'dikonfirmasi' => 'Dikonfirmasi (DP/Pelunasan Diterima)',
                    'dipinjam' => 'Peralatan Sedang Dipinjam',
                    'dikembalikan' => 'Penyewaan Selesai (Alat Dikembalikan)',
                    'dibatalkan' => 'Booking Dibatalkan',
                    default => ucfirst($rental->status),
                };
            @endphp
            <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-800/40 border border-slate-800">
                <div class="space-y-0.5">
                    <span class="text-[11px] uppercase tracking-wider text-slate-400 font-bold block">Status Pemesanan</span>
                    <span class="text-sm font-semibold text-slate-200">
                        @if($rental->status === 'menunggu_konfirmasi')
                            Pesanan Anda telah tercatat di sistem toko.
                        @elseif($rental->status === 'dikonfirmasi')
                            Unit peralatan telah diamankan dan siap diambil sesuai jadwal.
                        @elseif($rental->status === 'dipinjam')
                            Alat sudah diserahterimakan dan sedang dalam pemakaian pendakian.
                        @else
                            {{ $statusLabel }}
                        @endif
                    </span>
                </div>
                <span class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $statusBadge }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <!-- Identitas Penyewa & Info Jadwal Sewa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <!-- Data Penyewa -->
                <div class="space-y-2 p-5 rounded-2xl bg-slate-800/50 border border-slate-800/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Data Diri Penyewa / Pemesan</p>
                    <p class="font-bold text-white text-base">{{ $rental->customer->name }}</p>
                    <div class="space-y-1 text-xs text-slate-300 font-mono">
                        <p><span class="text-slate-500">NIK/SIM:</span> {{ $rental->customer->identity_number }}</p>
                        <p><span class="text-slate-500">No. WhatsApp:</span> {{ $rental->customer->phone }}</p>
                    </div>
                    <p class="text-xs text-slate-400 pt-1 border-t border-slate-700/50">
                        <span class="text-slate-500">Alamat:</span> {{ $rental->customer->address ?? '-' }}
                    </p>
                </div>

                <!-- Informasi Jadwal Sewa -->
                @php
                    $duration = $rental->duration();
                @endphp
                <div class="space-y-2 p-5 rounded-2xl bg-slate-800/50 border border-slate-800/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jadwal Pengambilan &amp; Pengembalian</p>
                    <div class="flex justify-between text-xs text-slate-300">
                        <span class="text-slate-400">Ambil Alat (Mulai):</span>
                        <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-300">
                        <span class="text-slate-400">Kembali (Selesai):</span>
                        <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-300 pt-1 border-t border-slate-700/50">
                        <span class="text-slate-400">Durasi Pemakaian:</span>
                        <span class="font-bold text-emerald-400 font-mono">{{ $duration }} Hari</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-300 pt-1 border-t border-slate-700/50">
                        <span class="text-slate-400">Metode Pembayaran:</span>
                        <span class="font-bold text-white uppercase">{{ ($rental->payment_method ?? '') === 'transfer' ? 'QRIS' : 'TUNAI' }}</span>
                    </div>
                    @if($rental->notes)
                        <div class="text-[11px] text-slate-400 pt-1">
                            <span class="text-slate-500">Catatan Pemesan:</span> {{ $rental->notes }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tabel Peralatan yang Dipesan -->
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Rincian Perlengkapan Pendakian</p>
                <div class="overflow-x-auto rounded-2xl border border-slate-800">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-800/80 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-4 py-3 text-center">No</th>
                                <th class="px-4 py-3">Nama Alat Pendakian</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Tarif / Hari</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 bg-slate-900/50">
                            @foreach($rental->items as $idx => $item)
                                <tr>
                                    <td class="px-4 py-3 text-center text-slate-500 font-mono text-xs">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-white">{{ $item->item->name }}</div>
                                        <div class="text-xs text-slate-400 font-mono">
                                            {{ $item->item->code }} &bull; {{ $item->item->category->name ?? 'Outdoor' }}
                                            @if($item->selected_size)
                                                &bull; <span class="text-indigo-300 font-semibold">Ukuran: {{ $item->selected_size }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-mono font-medium">{{ $item->quantity }} unit</td>
                                    <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($item->daily_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-white">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ringkasan Biaya & Status Pembayaran -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <!-- Petunjuk Pengambilan Alat di Basecamp -->
                <div class="p-5 rounded-2xl bg-emerald-950/20 border border-emerald-500/20 space-y-2.5 text-xs text-slate-300">
                    <p class="font-bold text-emerald-400 uppercase tracking-wider flex items-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Petunjuk Serah Terima Alat</span>
                    </p>
                    <ol class="list-decimal list-inside space-y-1.5 leading-relaxed text-slate-300">
                        <li>Tunjukkan <strong>Bukti Booking ini</strong> (digital/cetak) kepada petugas konter saat pengambilan barang.</li>
                        <li>Wajib meninggalkan <strong>kartu identitas asli</strong> (KTP / SIM / KTM) yang masih berlaku sebagai jaminan.</li>
                        <li>Lakukan pengecekan fisik kelengkapan &amp; kebersihan alat bersama staf sebelum meninggalkan toko.</li>
                        <li>Pengembalian barang terlambat akan dikenakan denda sesuai ketentuan rental.</li>
                    </ol>
                </div>

                <!-- Perhitungan Neraca Biaya -->
                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-800 space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-300">
                        <span>Total Biaya Sewa ({{ $duration }} Hari)</span>
                        <span class="font-mono font-semibold text-white">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Uang Jaminan (Deposit)</span>
                        <span class="font-mono text-amber-400">Rp {{ number_format($rental->deposit, 0, ',', '.') }}</span>
                    </div>
                    @if($rental->late_fee > 0)
                        <div class="flex justify-between text-slate-300">
                            <span>Denda Keterlambatan</span>
                            <span class="font-mono text-amber-400">Rp {{ number_format($rental->late_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($rental->damage_fee > 0)
                        <div class="flex justify-between text-slate-300">
                            <span>Denda Kerusakan / Hilang</span>
                            <span class="font-mono text-rose-400">Rp {{ number_format($rental->damage_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-300 pt-2 border-t border-slate-700">
                        <span>Total Pembayaran Masuk</span>
                        <span class="font-mono font-bold text-emerald-400">Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @php
                        $grandTotal = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;
                        $balance = max(0, $grandTotal - (float) $rental->paid_amount);
                    @endphp
                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-slate-700">
                        <span class="text-white">Sisa Tagihan:</span>
                        <span class="font-mono {{ $balance > 0 ? 'text-amber-400' : 'text-emerald-400' }}">
                            {{ $balance > 0 ? 'Rp ' . number_format($balance, 0, ',', '.') : 'LUNAS' }}
                        </span>
                    </div>
                </div>
            </div>

            @if($rental->payment_method === 'transfer' && $balance > 0 && $rental->status !== 'dibatalkan')
                <x-qris-payment-box :amount="$balance" :compact="true" title="Scan QRIS Resmi Sagara Outdoor untuk Pembayaran" />
            @endif

            <!-- Footer Bukti Booking & Tanda Tangan Ringkas -->
            <div class="pt-6 border-t border-slate-800 text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <p class="font-medium text-slate-300">Terima kasih telah mempercayakan petualangan Anda pada {{ $settings['business_name'] }}.</p>
                    <p class="text-[11px] text-slate-500">Bukti booking ini adalah dokumen elektronik resmi yang sah.</p>
                </div>
                <div class="text-center sm:text-right">
                    <p class="text-slate-400 text-[11px]">Malang, {{ $rental->created_at->translatedFormat('d F Y') }}</p>
                    <p class="font-bold text-slate-200 mt-1">{{ $settings['business_name'] }}</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
