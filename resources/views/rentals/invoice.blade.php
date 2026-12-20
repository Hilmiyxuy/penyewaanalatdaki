<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Sewa - {{ $rental->code }} - {{ $settings['business_name'] }}</title>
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
                color: black !important;
            }
            .invoice-card {
                border: 1px solid #e2e8f0 !important;
                box-shadow: none !important;
                background: white !important;
                color: black !important;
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
        <div class="no-print flex items-center justify-between p-4 rounded-2xl bg-slate-900/90 border border-slate-800 backdrop-blur">
            <div class="flex items-center space-x-3">
                <a href="{{ route('rentals.show', $rental) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Detail
                </a>
                <span class="text-xs text-slate-400 font-mono">Kode Transaksi: {{ $rental->code }}</span>
            </div>

            <div class="flex items-center space-x-2">
                <x-theme-toggle variant="button" />

                <button onclick="window.print()"
                        class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-1.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Nota
                </button>
                <a href="{{ route('rentals.invoice', ['rental' => $rental, 'pdf' => 1]) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>

        <!-- Sheet Nota Invoice -->
        <div class="invoice-card p-8 sm:p-10 rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl space-y-8">
            <!-- Header Usaha & Nomor Nota -->
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6 pb-6 border-b border-slate-800">
                <div class="space-y-1">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $settings['business_name'] }}" class="h-12 w-auto object-contain">
                        <span class="text-2xl font-black tracking-tight text-white uppercase">{{ $settings['business_name'] }}</span>
                    </div>
                    <p class="text-xs text-slate-400 max-w-sm">{{ $settings['business_address'] }}</p>
                    <p class="text-xs text-emerald-400 font-mono">Telepon/WA: {{ $settings['business_phone'] }}</p>
                </div>

                <div class="text-left sm:text-right space-y-1">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        NOTA PENYEWAAN
                    </span>
                    <h1 class="text-xl font-bold font-mono text-white">{{ $rental->code }}</h1>
                    <p class="text-xs text-slate-400">
                        Tanggal Terbit: {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
            </div>

            <!-- Identitas Penyewa & Info Sewa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div class="space-y-2 p-4 rounded-xl bg-slate-800/50 border border-slate-800/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Penyewa (Customer)</p>
                    <p class="font-bold text-white text-base">{{ $rental->customer->name }}</p>
                    <p class="text-xs text-slate-300 font-mono">NIK: {{ $rental->customer->identity_number }}</p>
                    <p class="text-xs text-slate-300 font-mono">No. Telepon: {{ $rental->customer->phone }}</p>
                    <p class="text-xs text-slate-400">Alamat: {{ $rental->customer->address ?? '-' }}</p>
                </div>

                @php
                    $duration = $rental->duration();
                @endphp
                <div class="space-y-2 p-4 rounded-xl bg-slate-800/50 border border-slate-800/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Durasi Sewa</p>
                    <div class="flex justify-between text-xs text-slate-300">
                        <span>Tanggal Mulai (Ambil):</span>
                        <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-300">
                        <span>Tanggal Selesai (Kembali):</span>
                        <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-300">
                        <span>Total Durasi:</span>
                        <span class="font-bold text-emerald-400 font-mono">{{ $duration }} Hari</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-300 pt-1 border-t border-slate-700/60">
                        <span>Status Saat Ini:</span>
                        <span class="font-bold uppercase text-xs
                            {{ $rental->status === 'dikembalikan' ? 'text-emerald-400' : ($rental->status === 'dipinjam' ? 'text-cyan-400' : 'text-amber-400') }}">
                            {{ str_replace('_', ' ', $rental->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tabel Barang yang Disewa -->
            <div class="overflow-x-auto rounded-xl border border-slate-800">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/80 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Alat Pendakian</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-right">Tarif / Hari</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-900/50">
                        @foreach($rental->items as $idx => $item)
                            <tr>
                                <td class="px-4 py-3 text-slate-500 font-mono">{{ $idx + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white">{{ $item->item->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono">
                                        {{ $item->item->code }} &bull; {{ $item->item->category->name ?? 'Outdoor' }}
                                        @if($item->selected_size)
                                            &bull; <span class="text-indigo-300 font-semibold">Ukuran: {{ $item->selected_size }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-mono">{{ $item->quantity }} unit</td>
                                <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($item->daily_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono font-medium text-white">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan Biaya & Pembayaran -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <!-- Riwayat Pembayaran Tercatat -->
                <div class="space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Riwayat Pembayaran</p>
                    <div class="space-y-2">
                        @forelse($rental->payments as $payment)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/60 border border-slate-800 text-xs">
                                <div>
                                    <span class="font-bold text-white uppercase">{{ str_replace('_', ' ', $payment->type) }}</span>
                                    <span class="text-slate-400 font-mono ml-1">({{ $payment->method === 'transfer' ? 'QRIS' : ucfirst($payment->method) }})</span>
                                    <p class="text-[11px] text-slate-400">{{ \Carbon\Carbon::parse($payment->paid_at)->translatedFormat('d M Y, H:i') }}</p>
                                </div>
                                <span class="font-bold font-mono {{ $payment->type === 'pengembalian_deposit' ? 'text-amber-400' : 'text-emerald-400' }}">
                                    {{ $payment->type === 'pengembalian_deposit' ? '-' : '+' }} Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 italic">Belum ada catatan pembayaran.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Perhitungan Neraca -->
                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-800 space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-300">
                        <span>Total Biaya Sewa ({{ $duration }} Hari)</span>
                        <span class="font-mono text-white">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</span>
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
                        <span>Total Pembayaran Diterima</span>
                        <span class="font-mono font-bold text-emerald-400">Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @php
                        $grandTotal = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;
                        $balance = max(0, $grandTotal - (float) $rental->paid_amount);
                    @endphp
                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-slate-700">
                        <span class="text-white">Sisa Tagihan:</span>
                        <span class="font-mono {{ $balance > 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                            {{ $balance > 0 ? 'Rp ' . number_format($balance, 0, ',', '.') : 'LUNAS' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Syarat & Ketentuan serta Tanda Tangan -->
            <div class="pt-6 border-t border-slate-800 space-y-6">
                <div class="text-xs text-slate-400 space-y-1">
                    <p class="font-bold text-slate-300">Syarat &amp; Ketentuan Sewa (Sagara Outdoor):</p>
                    <p>1. Meninggalkan kartu identitas diri (KTP / SIM / KTM).</p>
                    <p>2. Melebihi durasi sewa dikenakan tambahan biaya 20% per hari.</p>
                    <p>3. Barang hilang atau rusak sepenuhnya menjadi tanggung jawab penyewa.</p>
                </div>

                <div class="grid grid-cols-2 gap-8 text-center text-xs pt-4">
                    <div class="space-y-12">
                        <p class="text-slate-400">Penyewa,</p>
                        <div>
                            <p class="font-bold text-white underline">{{ $rental->customer->name }}</p>
                        </div>
                    </div>
                    <div class="space-y-12">
                        <p class="text-slate-400">Petugas Konter,</p>
                        <div>
                            <p class="font-bold text-white underline">{{ $rental->creator->name ?? 'Staf Sagara Outdoor' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
