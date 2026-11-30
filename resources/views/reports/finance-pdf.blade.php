<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $businessName }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #333333;
            margin: 0;
            padding: 10px 15px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #059669;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .business-title {
            font-size: 16px;
            font-weight: bold;
            color: #065f46;
            margin: 0;
            text-transform: uppercase;
        }
        .business-meta {
            font-size: 9px;
            color: #666666;
            margin: 3px 0 0 0;
        }
        .report-title {
            font-size: 12px;
            font-weight: bold;
            color: #111827;
            margin-top: 6px;
            text-decoration: underline;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            font-size: 9px;
        }
        .meta-table td {
            padding: 2px 4px;
        }
        .summary-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .summary-box th {
            background-color: #e2e8f0;
            padding: 5px 8px;
            text-align: left;
            font-size: 9px;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .summary-box td {
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th {
            background-color: #065f46;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            font-size: 8.5px;
            border: 1px solid #047857;
        }
        .data-table td {
            padding: 4px 6px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .font-mono {
            font-family: monospace;
        }
        .footer {
            margin-top: 25px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
            font-size: 9px;
        }
        .signature-line {
            margin-top: 45px;
            border-bottom: 1px solid #333333;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Kop Laporan Resmi -->
    <div class="header">
        @if(file_exists(public_path('images/logo.png')))
            <div style="margin-bottom: 5px;">
                <img src="{{ public_path('images/logo.png') }}" style="height: 48px; width: auto;" alt="Logo">
            </div>
        @endif
        <h1 class="business-title">{{ $businessName }}</h1>
        <p class="business-meta">{{ $businessAddress }} &bull; Telp/WA: {{ $businessPhone }}</p>
        <div class="report-title">LAPORAN KEUANGAN & PENDAPATAN SEWA</div>
    </div>

    <!-- Informasi Dokumen -->
    <table class="meta-table">
        <tr>
            <td style="width: 15%;"><strong>Periode Data</strong></td>
            <td style="width: 35%;">: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</td>
            <td style="width: 20%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 30%;">: {{ $generatedAt }} WIB</td>
        </tr>
        <tr>
            <td><strong>Total Transaksi</strong></td>
            <td>: {{ $summary['total_transactions'] }} transaksi</td>
            <td><strong>Dicetak Oleh</strong></td>
            <td>: Administrator / Pemilik Usaha</td>
        </tr>
    </table>

    <!-- Tabel Rekapitulasi Angka -->
    <table class="summary-box">
        <tr>
            <th colspan="2" style="font-weight: bold; color: #065f46;">REKAPITULASI TOTAL ARUS KEUANGAN</th>
            <th colspan="2" style="font-weight: bold; color: #065f46;">RINCIAN DENDA & PEMBAYARAN</th>
        </tr>
        <tr>
            <td style="width: 25%;">Total Pendapatan Kotor</td>
            <td style="width: 25%; font-weight: bold; color: #059669;" class="text-right font-mono">
                Rp {{ number_format($summary['total_gross'], 0, ',', '.') }}
            </td>
            <td style="width: 25%;">Denda Keterlambatan</td>
            <td style="width: 25%; font-weight: bold;" class="text-right font-mono">
                Rp {{ number_format($summary['total_late_fee'], 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>Pendapatan Sewa Murni</td>
            <td class="text-right font-mono">
                Rp {{ number_format($summary['total_rental'], 0, ',', '.') }}
            </td>
            <td>Denda Kerusakan / Kehilangan</td>
            <td class="text-right font-mono">
                Rp {{ number_format($summary['total_damage_fee'], 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>Deposit Masuk</td>
            <td class="text-right font-mono">
                Rp {{ number_format($summary['total_deposit'], 0, ',', '.') }}
            </td>
            <td>Deposit Dikembalikan (Refund)</td>
            <td class="text-right font-mono">
                Rp {{ number_format($summary['total_deposit_refunded'], 0, ',', '.') }}
            </td>
        </tr>
        <tr style="background-color: #ecfdf5;">
            <td style="font-weight: bold;">Total Kas Bersih Masuk</td>
            <td style="font-weight: bold; color: #047857;" class="text-right font-mono">
                Rp {{ number_format($summary['total_paid_received'], 0, ',', '.') }}
            </td>
            <td>Metode Pembayaran Dominan</td>
            <td class="text-right font-bold">
                {{ !empty($paymentMethods) ? strtoupper(array_search(max($paymentMethods), $paymentMethods)) : 'TUNAI' }}
            </td>
        </tr>
    </table>

    <!-- Rincian Transaksi -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 17%;">Kode Transaksi</th>
                <th style="width: 10%;">Tgl Sewa</th>
                <th style="width: 18%;">Pelanggan</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 13%;" class="text-right">Sewa Murni</th>
                <th style="width: 12%;" class="text-right">Denda</th>
                <th style="width: 16%;" class="text-right">Total Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($allRentals as $rental)
                @php
                    $dendaTotal = (float) $rental->late_fee + (float) $rental->damage_fee;
                    $tagihanTotal = (float) $rental->rental_total + $dendaTotal;
                @endphp
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td class="font-mono font-bold">{{ $rental->code }}</td>
                    <td>{{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}</td>
                    <td>{{ $rental->customer ? substr($rental->customer->name, 0, 20) : '-' }}</td>
                    <td>{{ ucfirst($rental->status) }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ $dendaTotal > 0 ? 'Rp ' . number_format($dendaTotal, 0, ',', '.') : '-' }}</td>
                    <td class="text-right font-mono font-bold">Rp {{ number_format($tagihanTotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Tanda Tangan Pengesahan -->
    <div class="footer">
        <div class="signature-box">
            <p>{{ $businessAddress ? explode(',', $businessAddress)[0] : 'Malang' }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p style="margin-top: 5px;">Disahkan oleh Pemilik Usaha,</p>
            <div class="signature-line">
                {{ \Illuminate\Support\Facades\Auth::user()->name ?? 'Pemilik Sagara Outdoor' }}
            </div>
            <p style="margin-top: 3px; color: #666666;">Administrator / Owner</p>
        </div>
    </div>
</body>
</html>
