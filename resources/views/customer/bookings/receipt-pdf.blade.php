<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bukti-Booking-{{ $rental->code }}</title>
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
            font-size: 15px;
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
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0f172a;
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
            margin-bottom: 15px;
        }
        .summary-box {
            width: 48%;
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
        .notice-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 9px;
            color: #166534;
        }
        .footer-table {
            width: 100%;
            margin-top: 15px;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <!-- Header Usaha -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 55%; vertical-align: top;">
                <table cellpadding="0" cellspacing="0" style="border: none;">
                    <tr>
                        @if(file_exists(public_path('images/logo.png')))
                            <td style="vertical-align: middle; padding-right: 10px; border: none;">
                                <img src="{{ public_path('images/logo.png') }}" style="height: 40px; width: auto;" alt="Logo">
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
            <td style="width: 45%; vertical-align: top;">
                <div class="inv-title">BUKTI BOOKING PENYEWAAN</div>
                <div class="inv-meta">Kode Booking: <strong style="color: #0f172a; font-size: 12px;">{{ $rental->code }}</strong></div>
                <div class="inv-meta">Tanggal: {{ $rental->created_at->format('d/m/Y H:i') }} WIB</div>
                <div class="inv-meta" style="margin-top: 3px;">
                    Status: <span class="status-badge">{{ str_replace('_', ' ', $rental->status) }}</span>
                </div>
            </td>
        </tr>
    </table>

    <!-- Data Pelanggan & Durasi Sewa -->
    <table class="info-table" cellpadding="0" cellspacing="10">
        <tr>
            <td class="info-box" style="width: 50%;">
                <div class="info-box-title">Identitas Penyewa / Pemesan</div>
                <strong>{{ $rental->customer->name }}</strong><br>
                NIK/SIM: {{ $rental->customer->identity_number }}<br>
                Telepon: {{ $rental->customer->phone }}<br>
                Alamat: {{ $rental->customer->address ?? '-' }}
            </td>
            <td class="info-box" style="width: 50%;">
                <div class="info-box-title">Jadwal Pengambilan &amp; Pengembalian</div>
                @php
                    $duration = $rental->duration();
                @endphp
                Tgl Ambil (Mulai): <strong>{{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}</strong><br>
                Tgl Selesai / Kembali: <strong>{{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}</strong><br>
                Durasi Sewa: <strong>{{ $duration }} Hari</strong><br>
                Metode Pembayaran: <strong>{{ ($rental->payment_method ?? '') === 'transfer' ? 'QRIS' : 'Tunai' }}</strong>
            </td>
        </tr>
    </table>

    <!-- Rincian Alat Pendakian yang Dipesan -->
    <table class="item-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 50%;">Nama Alat Pendakian</th>
                <th class="text-center" style="width: 15%;">Jumlah</th>
                <th class="text-right" style="width: 15%;">Tarif / Hari</th>
                <th class="text-right" style="width: 15%;">Subtotal</th>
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
                <div class="notice-box">
                    <strong>Petunjuk Pengambilan Alat di Basecamp:</strong><br>
                    1. Tunjukkan bukti booking ini saat serah terima barang.<br>
                    2. Bawa kartu identitas resmi asli (KTP / SIM) penanggung jawab.<br>
                    3. Cek kondisi &amp; kelengkapan barang sebelum meninggalkan basecamp.<br>
                    4. Keterlambatan pengembalian dikenakan denda sesuai tarif harian.
                </div>
            </td>
            <td style="width: 50%; vertical-align: top;">
                <table class="summary-box" style="width: 100%;" cellpadding="4" cellspacing="0">
                    <tr>
                        <td class="summary-row">Total Biaya Sewa ({{ $duration }} Hari)</td>
                        <td class="summary-row text-right font-mono">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="summary-row">Uang Jaminan (Deposit)</td>
                        <td class="summary-row text-right font-mono">Rp {{ number_format($rental->deposit, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="summary-row" style="color: #047857;">Pembayaran Masuk</td>
                        <td class="summary-row text-right font-mono" style="color: #047857;">Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    @php
                        $grandTotal = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;
                        $balance = max(0, $grandTotal - (float) $rental->paid_amount);
                    @endphp
                    <tr class="summary-row-total">
                        <td class="summary-row">Sisa Tagihan</td>
                        <td class="summary-row text-right font-mono" style="color: {{ $balance > 0 ? '#b45309' : '#047857' }};">
                            {{ $balance > 0 ? 'Rp ' . number_format($balance, 0, ',', '.') : 'LUNAS' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Footer Dokumen -->
    <table class="footer-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="font-size: 9px; color: #64748b;">
                Bukti booking ini diterbitkan otomatis oleh sistem {{ $settings['business_name'] }}.<br>
                Pertanyaan dan konfirmasi: WhatsApp {{ $settings['business_phone'] }}.
            </td>
            <td style="font-size: 9px; color: #64748b; text-align: right;">
                Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
            </td>
        </tr>
    </table>

</body>
</html>
