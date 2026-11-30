<?php

namespace App\Support;

use Carbon\Carbon;

class Format
{
    /**
     * Format number to Indonesian Rupiah.
     */
    public static function rupiah(mixed $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }

    /**
     * Format date in Indonesian readable format (e.g. 05 Okt 2026).
     */
    public static function date(mixed $date, bool $withTime = false): string
    {
        if (! $date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        $carbon->locale('id');

        return $withTime
            ? $carbon->translatedFormat('d M Y, H:i')
            : $carbon->translatedFormat('d M Y');
    }

    /**
     * Sanitize and format phone number for WhatsApp wa.me link.
     */
    public static function waLink(string $phone, string $message = ''): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleaned, '0')) {
            $cleaned = '62'.substr($cleaned, 1);
        }

        $url = 'https://wa.me/'.$cleaned;
        if (! empty($message)) {
            $url .= '?text='.urlencode($message);
        }

        return $url;
    }
}
