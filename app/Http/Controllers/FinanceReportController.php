<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Sale;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceReportController extends Controller
{
    /**
     * Tampilkan halaman laporan keuangan dengan filter periode dan rincian transaksi.
     */
    public function index(Request $request): View
    {
        $data = $this->prepareReportData($request);

        return view('reports.finance', $data);
    }

    /**
     * Export data laporan keuangan dalam format CSV yang kompatibel penuh dengan Microsoft Excel.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $data = $this->prepareReportData($request);
        $startDate = $data['startDate'];
        $endDate = $data['endDate'];

        $filename = "Laporan_Keuangan_Sagara_{$startDate}_sd_{$endDate}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // Tulis UTF-8 BOM agar Excel membaca karakter khusus dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Laporan
            fputcsv($handle, ['LAPORAN KEUANGAN & PENDAPATAN SEWA']);
            fputcsv($handle, ['Nama Usaha', Setting::get('business_name', 'Sagara Outdoor')]);
            fputcsv($handle, ['Periode', $data['startDate'].' s/d '.$data['endDate']]);
            fputcsv($handle, ['Tanggal Unduh', Carbon::now()->translatedFormat('d F Y H:i:s')]);
            fputcsv($handle, []);

            // Ringkasan Keuangan
            fputcsv($handle, ['RINGKASAN TOTAL KEUANGAN']);
            fputcsv($handle, ['Metrik', 'Nominal (Rp)']);
            fputcsv($handle, ['Total Pendapatan Kotor', $data['summary']['total_gross']]);
            fputcsv($handle, ['Total Sewa Murni', $data['summary']['total_rental']]);
            fputcsv($handle, ['Total Denda Keterlambatan', $data['summary']['total_late_fee']]);
            fputcsv($handle, ['Total Denda Kerusakan/Hilang', $data['summary']['total_damage_fee']]);
            fputcsv($handle, ['Total Deposit Diterima', $data['summary']['total_deposit']]);
            fputcsv($handle, ['Total Deposit Dikembalikan', $data['summary']['total_deposit_refunded']]);
            fputcsv($handle, ['Total Pembayaran Bersih Diterima', $data['summary']['total_paid_received']]);
            fputcsv($handle, []);

            // Tabel Rincian Transaksi
            fputcsv($handle, ['RINCIAN TRANSAKSI SEWA']);
            fputcsv($handle, [
                'No.',
                'Kode Transaksi',
                'Tanggal Sewa',
                'Tanggal Kembali',
                'Nama Pelanggan',
                'Status',
                'Biaya Sewa (Rp)',
                'Denda Terlambat (Rp)',
                'Denda Kerusakan (Rp)',
                'Total Tagihan (Rp)',
                'Deposit (Rp)',
                'Total Terbayar (Rp)',
                'Metode',
            ]);

            $no = 1;
            foreach ($data['allRentals'] as $rental) {
                $totalTagihan = (float) $rental->rental_total + (float) $rental->late_fee + (float) $rental->damage_fee;

                fputcsv($handle, [
                    $no++,
                    $rental->code,
                    Carbon::parse($rental->start_date)->format('d/m/Y'),
                    $rental->returned_at ? Carbon::parse($rental->returned_at)->format('d/m/Y') : Carbon::parse($rental->end_date)->format('d/m/Y'),
                    $rental->customer ? $rental->customer->name : '-',
                    strtoupper($rental->status),
                    $rental->rental_total,
                    $rental->late_fee,
                    $rental->damage_fee,
                    $totalTagihan,
                    $rental->deposit,
                    $rental->paid_amount,
                    strtoupper($rental->payment_method),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export data laporan keuangan dalam format dokumen PDF resmi.
     */
    public function exportPdf(Request $request): Response
    {
        $data = $this->prepareReportData($request);
        $data['businessName'] = Setting::get('business_name', 'Sagara Outdoor');
        $data['businessPhone'] = Setting::get('business_phone', '081234567890');
        $data['businessAddress'] = Setting::get('business_address', 'Jl. Rinjani No. 10, Malang');
        $data['generatedAt'] = Carbon::now()->translatedFormat('d F Y, H:i');

        $pdf = Pdf::loadView('reports.finance-pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = "Laporan_Keuangan_Sagara_{$data['startDate']}_sd_{$data['endDate']}.pdf";

        return $pdf->download($filename);
    }

    /**
     * Helper untuk menghitung metrik agregat dan memfilter data rental berdasarkan periode.
     */
    protected function prepareReportData(Request $request): array
    {
        $preset = $request->input('preset', 'this_month');
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        // Tentukan batas tanggal
        if ($startDateInput && $endDateInput) {
            $startDate = Carbon::parse($startDateInput)->startOfDay()->format('Y-m-d');
            $endDate = Carbon::parse($endDateInput)->endOfDay()->format('Y-m-d');
            $preset = 'custom';
        } else {
            switch ($preset) {
                case 'today':
                    $startDate = Carbon::today()->format('Y-m-d');
                    $endDate = Carbon::today()->format('Y-m-d');
                    break;
                case 'this_week':
                    $startDate = Carbon::now()->startOfWeek()->format('Y-m-d');
                    $endDate = Carbon::now()->endOfWeek()->format('Y-m-d');
                    break;
                case 'this_year':
                    $startDate = Carbon::now()->startOfYear()->format('Y-m-d');
                    $endDate = Carbon::now()->endOfYear()->format('Y-m-d');
                    break;
                case 'all':
                    $startDate = '2020-01-01';
                    $endDate = Carbon::now()->addYear()->format('Y-m-d');
                    break;
                case 'this_month':
                default:
                    $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                    $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
                    $preset = 'this_month';
                    break;
            }
        }

        // Query transaksi dalam rentang periode (berdasarkan tanggal mulai sewa)
        $baseQuery = Rental::with(['customer', 'creator', 'payments'])
            ->where('status', '!=', 'dibatalkan')
            ->whereDate('start_date', '>=', $startDate)
            ->whereDate('start_date', '<=', $endDate);

        // Agregasi metrik
        $summary = [
            'total_transactions' => (clone $baseQuery)->count(),
            'total_rental' => (float) (clone $baseQuery)->sum('rental_total'),
            'total_late_fee' => (float) (clone $baseQuery)->sum('late_fee'),
            'total_damage_fee' => (float) (clone $baseQuery)->sum('damage_fee'),
            'total_deposit' => (float) (clone $baseQuery)->sum('deposit'),
            'total_paid_received' => (float) (clone $baseQuery)->sum('paid_amount'),
        ];

        // Total pendapatan kotor = sewa + denda keterlambatan + denda kerusakan
        $summary['total_gross'] = $summary['total_rental'] + $summary['total_late_fee'] + $summary['total_damage_fee'];

        // Total deposit yang dikembalikan dalam periode ini
        $summary['total_deposit_refunded'] = (float) Payment::where('type', 'pengembalian_deposit')
            ->whereDate('paid_at', '>=', $startDate)
            ->whereDate('paid_at', '<=', $endDate)
            ->sum('amount');

        // Total pendapatan bersih toko (pendapatan kotor dikurangi deposit yang keluar)
        $summary['net_revenue'] = $summary['total_gross'];

        // Rekap penjualan barang (beli putus) pada periode yang sama
        $salesQuery = Sale::with('items.item')
            ->where('status', 'selesai')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $summary['total_sales_count'] = (clone $salesQuery)->count();
        $summary['total_sales'] = (float) (clone $salesQuery)->sum('total_amount');
        $salesList = (clone $salesQuery)->orderByDesc('created_at')->get();

        // Breakdown metode pembayaran (Tunai vs Transfer)
        $paymentMethods = (clone $baseQuery)
            ->select('payment_method', DB::raw('SUM(paid_amount) as total'))
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();

        // Daftar transaksi terpaginasi untuk antarmuka web
        $rentals = (clone $baseQuery)
            ->orderByDesc('start_date')
            ->paginate(15)
            ->withQueryString();

        // Seluruh data untuk export tanpa pagination
        $allRentals = (clone $baseQuery)
            ->orderByDesc('start_date')
            ->get();

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'preset' => $preset,
            'summary' => $summary,
            'paymentMethods' => $paymentMethods,
            'rentals' => $rentals,
            'allRentals' => $allRentals,
            'salesList' => $salesList,
        ];
    }
}
