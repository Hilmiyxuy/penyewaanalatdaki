<?php

namespace App\Services;

use App\Models\Rental;
use App\Models\Setting;
use Carbon\Carbon;

class WhatsAppService
{
    /**
     * Normalisasi nomor telepon ke format internasional Indonesia (62xxx).
     */
    public function normalizePhoneNumber(?string $phone): string
    {
        if (! $phone) {
            return '';
        }

        // Hapus karakter non-digit (spasi, strip, plus, tanda kurung)
        $clean = preg_replace('/[^0-9]/', '', $phone);

        // Jika diawali 08, ganti 0 dengan 62
        if (str_starts_with($clean, '0')) {
            $clean = '62'.substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            $clean = '62'.$clean;
        }

        return $clean;
    }

    /**
     * Generate URL tautan wa.me dengan teks pesan terenkripsi URL.
     */
    public function buildUrl(string $phone, string $message): string
    {
        $normalized = $this->normalizePhoneNumber($phone);
        if (empty($normalized)) {
            return '#';
        }

        return 'https://wa.me/'.$normalized.'?text='.rawurlencode($message);
    }

    /**
     * Ambil nama usaha mitra dari tabel settings.
     */
    protected function getBusinessName(): string
    {
        return Setting::get('business_name', 'Sagara Outdoor');
    }

    /**
     * Ambil alamat basecamp/toko dari tabel settings.
     */
    protected function getBusinessAddress(): string
    {
        return Setting::get('business_address', 'Jl. Rinjani No. 10, Malang, Jawa Timur');
    }

    /**
     * Ambil nomor telepon / WhatsApp admin toko dari tabel settings.
     */
    public function getBusinessPhone(): string
    {
        return Setting::get('business_phone', '081234567890');
    }

    /**
     * Format rincian daftar item alat pendakian yang disewa.
     */
    protected function formatItemList(Rental $rental): string
    {
        $lines = [];
        foreach ($rental->items as $index => $item) {
            $itemName = $item->item?->name ?? 'Alat';
            $qty = $item->quantity;
            $lines[] = ($index + 1).". {$itemName} ({$qty} unit)";
        }

        return implode("\n", $lines);
    }

    /**
     * Pesan 1: Konfirmasi Pemesanan / Booking & Instruksi Pembayaran.
     */
    public function getConfirmationMessage(Rental $rental): string
    {
        $shopName = $this->getBusinessName();
        $shopAddress = $this->getBusinessAddress();
        $customerName = $rental->customer?->name ?? 'Pelanggan';
        $startDate = Carbon::parse($rental->start_date)->translatedFormat('d M Y');
        $endDate = Carbon::parse($rental->end_date)->translatedFormat('d M Y');
        $duration = $rental->duration();
        $totalFormatted = 'Rp '.number_format($rental->rental_total, 0, ',', '.');
        $paidFormatted = 'Rp '.number_format($rental->paid_amount, 0, ',', '.');
        $remainingFormatted = 'Rp '.number_format($rental->remainingPayment(), 0, ',', '.');
        $itemsText = $this->formatItemList($rental);

        return "Halo Kak *{$customerName}*, salam lestari! 🌲🏕️\n\n".
            "Terima kasih telah melakukan pemesanan sewa alat pendakian di *{$shopName}*.\n\n".
            "📋 *RINCIAN BOOKING ANDA:*\n".
            "• No. Transaksi: *{$rental->code}*\n".
            "• Jadwal Sewa: *{$startDate}* s/d *{$endDate}* ({$duration} hari)\n".
            '• Status Booking: *'.strtoupper($rental->status)."*\n\n".
            "🎒 *ALAT YANG DISEWA:*\n".
            "{$itemsText}\n\n".
            "💰 *RINCIAN BIAYA:*\n".
            "• Total Biaya Sewa: *{$totalFormatted}*\n".
            "• Telah Dibayar (DP): *{$paidFormatted}*\n".
            "• Sisa Tagihan: *{$remainingFormatted}*\n\n".
            "📍 *LOKASI BASECAMP PENGAMBILAN:*\n".
            "{$shopAddress}\n\n".
            'Silakan simpan nomor transaksi ini dan bawa kartu identitas asli (KTP/SIM) saat serah terima barang. Ada yang ingin ditanyakan lagi Kak? 😊';
    }

    /**
     * Pesan 2: Pengingat Jadwal Pengambilan Barang (Pickup Reminder).
     */
    public function getPickupReminderMessage(Rental $rental): string
    {
        $shopName = $this->getBusinessName();
        $shopAddress = $this->getBusinessAddress();
        $customerName = $rental->customer?->name ?? 'Pelanggan';
        $startDate = Carbon::parse($rental->start_date)->translatedFormat('d M Y');
        $itemsText = $this->formatItemList($rental);

        return "Halo Kak *{$customerName}*, salam dari *{$shopName}*! 🎒🏔️\n\n".
            "Mengingatkan bahwa jadwal pengambilan sewa alat pendakian Anda dengan kode *{$rental->code}* adalah pada hari/tanggal *{$startDate}*.\n\n".
            "📦 *DAFTAR PERLENGKAPAN:*\n".
            "{$itemsText}\n\n".
            "⚠️ *CATATAN PENGAMBILAN:*\n".
            "1. Harap membawa identitas asli (KTP / SIM / KTM) yang masih berlaku sebagai jaminan sewa.\n".
            "2. Pengecekan fisik alat akan dilakukan bersama petugas konter sebelum serah terima.\n".
            "3. Lokasi pengambilan: {$shopAddress}.\n\n".
            'Sampai jumpa di basecamp dan semoga rencana pendakiannya lancar serta menyenangkan! 🌲';
    }

    /**
     * Pesan 3: Pengingat Batas Waktu Pengembalian (Return Reminder).
     */
    public function getReturnReminderMessage(Rental $rental): string
    {
        $shopName = $this->getBusinessName();
        $customerName = $rental->customer?->name ?? 'Pelanggan';
        $endDate = Carbon::parse($rental->end_date)->translatedFormat('d M Y');
        $itemsText = $this->formatItemList($rental);

        return "Halo Kak *{$customerName}*, semoga pendakiannya berjalan sukses dan berkesan! 🌄\n\n".
            "Kami dari *{$shopName}* ingin menginformasikan bahwa masa sewa perlengkapan gunung Anda (*{$rental->code}*) berakhir pada hari ini/tanggal *{$endDate}*.\n\n".
            "🎒 *ALAT YANG PERLU DIKEMBALIKAN:*\n".
            "{$itemsText}\n\n".
            "⏱️ Mohon kembalikan alat sebelum jam operasional toko berakhir agar terhindar dari denda keterlambatan harian.\n".
            'Pastikan alat dikembalikan dalam kondisi lengkap dan bersih ya Kak. Terima kasih banyak atas kerjasamanya! 🙏';
    }

    /**
     * Pesan 4: Ringkasan Nota / Pelunasan Transaksi Sewa.
     */
    public function getInvoiceSummaryMessage(Rental $rental): string
    {
        $shopName = $this->getBusinessName();
        $customerName = $rental->customer?->name ?? 'Pelanggan';
        $totalBill = 'Rp '.number_format($rental->totalBill(), 0, ',', '.');
        $paidFormatted = 'Rp '.number_format($rental->paid_amount, 0, ',', '.');
        $lateFee = 'Rp '.number_format($rental->late_fee, 0, ',', '.');
        $damageFee = 'Rp '.number_format($rental->damage_fee, 0, ',', '.');

        $statusKet = $rental->remainingPayment() <= 0 ? 'LUNAS ✅' : 'BELUM LUNAS (Sisa: Rp '.number_format($rental->remainingPayment(), 0, ',', '.').')';

        return "Halo Kak *{$customerName}*, terima kasih telah menyewa alat outdoor di *{$shopName}*! ⛺🧾\n\n".
            "📄 *RINGKASAN NOTA TRANSAKSI:*\n".
            "• Kode Sewa: *{$rental->code}*\n".
            "• Status: *{$statusKet}*\n".
            '• Biaya Pokok Sewa: Rp '.number_format($rental->rental_total, 0, ',', '.')."\n".
            ($rental->late_fee > 0 ? "• Denda Terlambat: {$lateFee}\n" : '').
            ($rental->damage_fee > 0 ? "• Denda Kerusakan: {$damageFee}\n" : '').
            "• Total Tagihan Akhir: *{$totalBill}*\n".
            "• Total Dibayar: *{$paidFormatted}*\n\n".
            'Terima kasih telah menjaga perlengkapan dengan baik. Sukses selalu untuk petualangan berikutnya, salam lestari! 🌲⛰️';
    }

    /**
     * Generate Link WhatsApp Konfirmasi Booking.
     */
    public function getConfirmationUrl(Rental $rental): string
    {
        return $this->buildUrl($rental->customer?->phone ?? '', $this->getConfirmationMessage($rental));
    }

    /**
     * Generate Link WhatsApp Pengingat Pengambilan.
     */
    public function getPickupReminderUrl(Rental $rental): string
    {
        return $this->buildUrl($rental->customer?->phone ?? '', $this->getPickupReminderMessage($rental));
    }

    /**
     * Generate Link WhatsApp Pengingat Pengembalian.
     */
    public function getReturnReminderUrl(Rental $rental): string
    {
        return $this->buildUrl($rental->customer?->phone ?? '', $this->getReturnReminderMessage($rental));
    }

    /**
     * Generate Link WhatsApp Ringkasan Nota.
     */
    public function getInvoiceSummaryUrl(Rental $rental): string
    {
        return $this->buildUrl($rental->customer?->phone ?? '', $this->getInvoiceSummaryMessage($rental));
    }

    /**
     * Generate Link WhatsApp untuk pelanggan menghubungi Toko (CS).
     */
    public function getContactShopUrl(?Rental $rental = null): string
    {
        $shopPhone = $this->getBusinessPhone();
        $shopName = $this->getBusinessName();

        if ($rental) {
            $msg = "Halo Admin {$shopName}, saya ingin konfirmasi mengenai booking sewa saya dengan kode *{$rental->code}*.";
        } else {
            $msg = "Halo Admin {$shopName}, saya ingin menanyakan informasi penyewaan alat pendakian gunung.";
        }

        return $this->buildUrl($shopPhone, $msg);
    }
}
