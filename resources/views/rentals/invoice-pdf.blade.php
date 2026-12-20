<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Nota-{{ $rental->code }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #1e293b;
            margin: 0;
            padding: 15px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .biz-title {
            font-size: 18px;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .biz-sub {
            font-size: 10px;
            color: #64748b;
        }
        .inv-title {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
            margin: 0;
        }
        .inv-meta {
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .info-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 8px 12px;
            vertical-align: top;
        }
        .info-box-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 4px;
        }
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .item-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 8px;
            text-align: left;
        }
        .item-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 10px;
        }
        .item-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-mono {
            font-family: 'Courier New', Courier, monospace;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-box {
            width: 45%;
            margin-left: auto;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        .summary-row {
            padding: 4px 8px;
            font-size: 10px;
        }
        .summary-row-total {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 11px;
            border-top: 1px solid #cbd5e1;
        }
        .terms {
            font-size: 9px;
            color: #64748b;
            margin-bottom: 25px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 8px;
        }
        .signature-table {
            width: 100%;
            margin-top: 20px;
        }
        .signature-col {
            width: 50%;
            text-align: center;
            font-size: 10px;
        }
        .signature-space {
            height: 45px;
        }
    </style>
</head>
<body>

    <!-- Header Usaha -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <table cellpadding="0" cellspacing="0" style="border: none;">
                    <tr>
                        @if(file_exists(public_path('images/logo.png')))
                            <td style="vertical-align: middle; padding-right: 10px; border: none;">
                                <img src="{{ public_path('images/logo.png') }}" style="height: 42px; width: auto;" alt="Logo">
                            </td>
                        @endif
                        <td style="vertical-align: middle; border: none;">
                            <div class="biz-title">{{ $settings['business_name'] }}</div>
                            <div class="biz-sub">{{ $settings['business_address'] }}</div>
                            <div class="biz-sub">Telepon/WhatsApp: {{ $settings['business_phone'] }}</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 40%; vertical-align: top;">
                <div class="inv-title">NOTA PENYEWAAN</div>
                <div class="inv-meta">No: <strong style="color: #0f172a;">{{ $rental->code }}</strong></div>
                <div class="inv-meta">Tanggal: {{ $rental->created_at->format('d/m/Y H:i') }}</div>
                <div class="inv-meta">Status: <strong style="text-transform: uppercase;">{{ str_replace('_', ' ', $rental->status) }}</strong></div>
            </td>
        </tr>
    </table>

    <!-- Data Pelanggan & Durasi Sewa -->
    <table class="info-table" cellpadding="0" cellspacing="10">
        <tr>
            <td class="info-box" style="width: 50%;">
                <div class="info-box-title">Identitas Penyewa</div>
                <strong>{{ $rental->customer->name }}</strong><br>
                NIK: {{ $rental->customer->identity_number }}<br>
                Telepon: {{ $rental->customer->phone }}<br>
                Alamat: {{ $rental->customer->address ?? '-' }}
            </td>
            <td class="info-box" style="width: 50%;">
                <div class="info-box-title">Informasi Jadwal Sewa</div>
                @php
                    $duration = $rental->duration();
                @endphp
                Tgl Mulai: <strong>{{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}</strong><br>
                Tgl Selesai: <strong>{{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}</strong><br>
                Durasi Sewa: <strong>{{ $duration }} Hari</strong><br>
                @if($rental->returned_at)
                    Tgl Dikembalikan: <strong>{{ \Carbon\Carbon::parse($rental->returned_at)->format('d/m/Y H:i') }}</strong>
                @endif
            </td>
        </tr>
    </table>

    <!-- Rincian Alat -->
    <table class="item-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 45%;">Nama Alat</th>
                <th class="text-center" style="width: 15%;">Jumlah</th>
                <th class="text-right" style="width: 15%;">Tarif/Hari</th>
                <th class="text-right" style="width: 20%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rental->items as $idx => $item)
                <tr>
                    <td class="text-center font-mono">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $item->item->name }}</strong><br>
                        <span style="font-size: 9px; color: #64748b;">
                            {{ $item->item->code }} ({{ $item->item->category->name ?? 'Outdoor' }})
                            @if($item->selected_size)
                                &bull; Ukuran: {{ $item->selected_size }}
                            @endif
                        </span>
                    </td>
                    <td class="text-center font-mono">{{ $item->quantity }} unit</td>
                    <td class="text-right font-mono">Rp {{ number_format($item->daily_price, 0, ',', '.') }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Ringkasan Biaya -->
    <table class="summary-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Riwayat Pembayaran:</div>
                <table style="width: 95%; font-size: 9px;" cellpadding="2" cellspacing="0">
                    @forelse($rental->payments as $payment)
                        <tr>
                            <td style="border-bottom: 1px dotted #cbd5e1;">{{ ucfirst(str_replace('_', ' ', $payment->type)) }} ({{ $payment->method === 'transfer' ? 'QRIS' : ucfirst($payment->method) }})</td>
                            <td class="text-right font-mono" style="border-bottom: 1px dotted #cbd5e1;">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="color: #94a3b8; font-style: italic;">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </table>
            </td>
            <td style="width: 50%; vertical-align: top;">
                <table class="summary-box" style="width: 100%;" cellpadding="4" cellspacing="0">
                    <tr>
                        <td class="summary-row">Total Biaya Sewa</td>
                        <td class="summary-row text-right font-mono">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="summary-row">Uang Jaminan (Deposit)</td>
                        <td class="summary-row text-right font-mono">Rp {{ number_format($rental->deposit, 0, ',', '.') }}</td>
                    </tr>
                    @if($rental->late_fee > 0)
                        <tr>
                            <td class="summary-row" style="color: #b45309;">Denda Keterlambatan</td>
                            <td class="summary-row text-right font-mono" style="color: #b45309;">Rp {{ number_format($rental->late_fee, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if($rental->damage_fee > 0)
                        <tr>
                            <td class="summary-row" style="color: #be123c;">Denda Kerusakan / Hilang</td>
                            <td class="summary-row text-right font-mono" style="color: #be123c;">Rp {{ number_format($rental->damage_fee, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="summary-row" style="font-weight: bold;">Total Pembayaran Diterima</td>
                        <td class="summary-row text-right font-mono" style="font-weight: bold;">Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    @php
                        $grandTotal = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;
                        $balance = max(0, $grandTotal - (float) $rental->paid_amount);
                    @endphp
                    <tr>
                        <td class="summary-row summary-row-total">Sisa Tagihan</td>
                        <td class="summary-row summary-row-total text-right font-mono" style="{{ $balance > 0 ? 'color: #be123c;' : 'color: #047857;' }}">
                            {{ $balance > 0 ? 'Rp ' . number_format($balance, 0, ',', '.') : 'LUNAS' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Ketentuan -->
    <div class="terms">
        <strong>Syarat &amp; Ketentuan Sewa (Sagara Outdoor):</strong><br>
        1. Meninggalkan kartu identitas diri (KTP / SIM / KTM).<br>
        2. Melebihi durasi sewa dikenakan tambahan biaya 20% per hari.<br>
        3. Barang hilang atau rusak sepenuhnya menjadi tanggung jawab penyewa.
    </div>

    <!-- Tanda Tangan -->
    <table class="signature-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="signature-col">
                Penyewa / Peminjam,
                <div class="signature-space"></div>
                <strong>( {{ $rental->customer->name }} )</strong>
            </td>
            <td class="signature-col">
                Petugas Konter,
                <div class="signature-space"></div>
                <strong>( {{ $rental->creator->name ?? 'Petugas Toko' }} )</strong>
            </td>
        </tr>
    </table>

</body>
</html>
