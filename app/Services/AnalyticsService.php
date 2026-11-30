<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Dapatkan ringkasan metrik utama untuk dasbor eksekutif.
     */
    public function getSummaryMetrics(): array
    {
        $today = Carbon::today()->format('Y-m-d');
        $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::now()->endOfMonth()->format('Y-m-d');

        $totalItems = Item::count();
        $totalPhysicalStock = (int) Item::sum('total_stock');
        $totalDamagedStock = (int) Item::sum('damaged_stock');

        // Total unit alat yang sedang dipinjam saat ini
        $activeRentedUnits = (int) DB::table('rental_items')
            ->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
            ->where('rentals.status', 'dipinjam')
            ->sum('rental_items.quantity');

        // Jumlah transaksi aktif
        $activeRentalsCount = Rental::where('status', 'dipinjam')->count();
        $confirmedBookingsCount = Rental::where('status', 'dikonfirmasi')->count();
        $pendingBookingsCount = Rental::where('status', 'menunggu_konfirmasi')->count();

        // Operasional hari ini
        $pickupsTodayCount = Rental::whereIn('status', ['dikonfirmasi', 'dipinjam'])
            ->whereDate('start_date', $today)
            ->count();

        $returnsTodayCount = Rental::where('status', 'dipinjam')
            ->whereDate('end_date', '<=', $today)
            ->count();

        // Pendapatan bulan ini (dari transaksi yang sudah dikembalikan atau payments bulan ini)
        $monthRevenue = (float) DB::table('rentals')
            ->where('status', 'dikembalikan')
            ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
            ->sum(DB::raw('rental_total + late_fee + damage_fee'));

        // Pendapatan bulan lalu untuk perbandingan tren
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
        $lastMonthRevenue = (float) DB::table('rentals')
            ->where('status', 'dikembalikan')
            ->whereBetween('start_date', [$startOfLastMonth, $endOfLastMonth])
            ->sum(DB::raw('rental_total + late_fee + damage_fee'));

        $revenueGrowth = 0.0;
        if ($lastMonthRevenue > 0) {
            $revenueGrowth = round((($monthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        }

        return [
            'total_items' => $totalItems,
            'total_stock' => $totalPhysicalStock,
            'damaged_stock' => $totalDamagedStock,
            'active_rented_units' => $activeRentedUnits,
            'active_rentals_count' => $activeRentalsCount,
            'confirmed_bookings_count' => $confirmedBookingsCount,
            'pending_bookings_count' => $pendingBookingsCount,
            'pickups_today_count' => $pickupsTodayCount,
            'returns_today_count' => $returnsTodayCount,
            'month_revenue' => $monthRevenue,
            'last_month_revenue' => $lastMonthRevenue,
            'revenue_growth' => $revenueGrowth,
        ];
    }

    /**
     * Query Analisis 1: Top 10 Alat Terlaris (Bagian 9)
     * Menghitung total kuantitas unit tersewa dan jumlah transaksi per alat.
     */
    public function getTopRentedItems(int $limit = 10): Collection
    {
        return DB::table('rental_items')
            ->join('items', 'items.id', '=', 'rental_items.item_id')
            ->join('rentals', 'rentals.id', '=', 'rental_items.rental_id')
            ->whereIn('rentals.status', ['dipinjam', 'dikembalikan'])
            ->select(
                'items.id',
                'items.name',
                'items.code',
                'items.total_stock',
                DB::raw('SUM(rental_items.quantity) as total_disewa'),
                DB::raw('COUNT(DISTINCT rental_items.rental_id) as jumlah_transaksi'),
                DB::raw('SUM(rental_items.subtotal) as total_omzet')
            )
            ->groupBy('items.id', 'items.name', 'items.code', 'items.total_stock')
            ->orderByDesc('total_disewa')
            ->limit($limit)
            ->get();
    }

    /**
     * Query Analisis 2: Pendapatan per Bulan (Bagian 9)
     * Mengelompokkan pendapatan sewa, denda keterlambatan, dan denda kerusakan 6 bulan terakhir.
     */
    public function getMonthlyRevenue(int $months = 6): Collection
    {
        $driver = DB::getDriverName();
        $dateExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', rentals.start_date)"
            : "DATE_FORMAT(rentals.start_date, '%Y-%m')";

        $startDate = Carbon::now()->subMonths($months - 1)->startOfMonth()->format('Y-m-d');

        $results = DB::table('rentals')
            ->where('status', 'dikembalikan')
            ->where('start_date', '>=', $startDate)
            ->select(
                DB::raw("{$dateExpr} as bulan"),
                DB::raw('SUM(rental_total) as pendapatan_sewa'),
                DB::raw('SUM(late_fee) as denda_terlambat'),
                DB::raw('SUM(damage_fee) as denda_kerusakan'),
                DB::raw('SUM(rental_total + late_fee + damage_fee) as total_pendapatan'),
                DB::raw('COUNT(*) as total_transaksi')
            )
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        // Format nama bulan Indonesia untuk grafik
        return $results->map(function ($item) {
            $carbon = Carbon::createFromFormat('Y-m', $item->bulan);
            $namaBulan = $carbon ? $carbon->translatedFormat('M Y') : $item->bulan;

            return [
                'bulan_key' => $item->bulan,
                'label' => $namaBulan,
                'pendapatan_sewa' => (float) $item->pendapatan_sewa,
                'denda_terlambat' => (float) $item->denda_terlambat,
                'denda_kerusakan' => (float) $item->denda_kerusakan,
                'total_pendapatan' => (float) $item->total_pendapatan,
                'total_transaksi' => (int) $item->total_transaksi,
            ];
        });
    }

    /**
     * Query Analisis 3: Pendapatan per Kategori Alat (Bagian 9)
     */
    public function getCategoryRevenue(): Collection
    {
        $results = DB::table('rental_items')
            ->join('items', 'items.id', '=', 'rental_items.item_id')
            ->join('categories', 'categories.id', '=', 'items.category_id')
            ->join('rentals', 'rentals.id', '=', 'rental_items.rental_id')
            ->where('rentals.status', 'dikembalikan')
            ->select(
                'categories.id',
                'categories.name as kategori',
                DB::raw('SUM(rental_items.subtotal) as pendapatan'),
                DB::raw('SUM(rental_items.quantity) as total_unit_disewa')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('pendapatan')
            ->get();

        $totalRevenue = $results->sum('pendapatan');

        return $results->map(function ($row) use ($totalRevenue) {
            $percentage = $totalRevenue > 0 ? round(((float) $row->pendapatan / $totalRevenue) * 100, 1) : 0;

            return [
                'kategori' => $row->kategori,
                'pendapatan' => (float) $row->pendapatan,
                'total_unit_disewa' => (int) $row->total_unit_disewa,
                'persentase' => $percentage,
            ];
        });
    }

    /**
     * Query Analisis 4: Frekuensi Kerusakan & Kehilangan per Alat (Bagian 9)
     */
    public function getItemDamageFrequency(): Collection
    {
        return DB::table('rental_items')
            ->join('items', 'items.id', '=', 'rental_items.item_id')
            ->whereIn('rental_items.return_condition', ['rusak_ringan', 'rusak_berat', 'hilang'])
            ->select(
                'items.id',
                'items.name',
                'items.code',
                DB::raw('COUNT(*) as kali_rusak'),
                DB::raw("SUM(CASE WHEN rental_items.return_condition = 'rusak_ringan' THEN 1 ELSE 0 END) as rusak_ringan"),
                DB::raw("SUM(CASE WHEN rental_items.return_condition = 'rusak_berat' THEN 1 ELSE 0 END) as rusak_berat"),
                DB::raw("SUM(CASE WHEN rental_items.return_condition = 'hilang' THEN 1 ELSE 0 END) as hilang"),
                DB::raw('SUM(rental_items.damage_fee) as total_denda_kerusakan')
            )
            ->groupBy('items.id', 'items.name', 'items.code')
            ->orderByDesc('kali_rusak')
            ->get();
    }

    /**
     * Query Analisis 5: Pola Hari Ramai Penyewaan (Bagian 9)
     * Mengelompokkan transaksi berdasarkan hari pengambilan (Senin - Minggu).
     */
    public function getBusyDayPatterns(): Collection
    {
        $driver = DB::getDriverName();

        // 0 = Minggu (SQLite), 1 = Minggu (MySQL)
        $dayIndexExpr = $driver === 'sqlite'
            ? "CAST(strftime('%w', start_date) AS INTEGER)"
            : '(DAYOFWEEK(start_date) - 1)';

        $dayMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        $counts = DB::table('rentals')
            ->where('status', '!=', 'dibatalkan')
            ->select(
                DB::raw("{$dayIndexExpr} as day_index"),
                DB::raw('COUNT(*) as jumlah_transaksi')
            )
            ->groupBy('day_index')
            ->get()
            ->keyBy('day_index');

        $result = collect();
        // Urutkan mulai dari Senin (1) hingga Minggu (0)
        $orderedIndices = [1, 2, 3, 4, 5, 6, 0];

        foreach ($orderedIndices as $idx) {
            $count = isset($counts[$idx]) ? (int) $counts[$idx]->jumlah_transaksi : 0;
            $result->push([
                'hari' => $dayMap[$idx],
                'day_index' => $idx,
                'jumlah_transaksi' => $count,
                'is_weekend' => in_array($idx, [5, 6, 0]),
            ]);
        }

        return $result;
    }

    /**
     * Analisis Utilisasi Alat:
     * Rasio hari tersewa dibanding kapasitas ketersediaan fisik dalam rentang waktu.
     */
    public function getItemUtilizationRate(int $daysBack = 60): Collection
    {
        $startDate = Carbon::now()->subDays($daysBack)->format('Y-m-d');
        $today = Carbon::today()->format('Y-m-d');

        $items = Item::where('is_active', true)->get();

        $results = collect();

        foreach ($items as $item) {
            if ($item->total_stock <= 0) {
                continue;
            }

            // Hitung total unit-hari yang disewa: SUM(quantity * duration)
            $rentals = DB::table('rental_items')
                ->join('rentals', 'rentals.id', '=', 'rental_items.rental_id')
                ->where('rental_items.item_id', $item->id)
                ->whereIn('rentals.status', ['dipinjam', 'dikembalikan'])
                ->where('rentals.start_date', '>=', $startDate)
                ->select(
                    'rental_items.quantity',
                    'rentals.start_date',
                    'rentals.end_date'
                )
                ->get();

            $totalRentedUnitDays = 0;
            foreach ($rentals as $rentalRow) {
                $start = Carbon::parse($rentalRow->start_date);
                $end = Carbon::parse($rentalRow->end_date);
                $duration = max(1, (int) $start->diffInDays($end));
                $totalRentedUnitDays += ((int) $rentalRow->quantity * $duration);
            }

            // Kapasitas maksimum unit-hari = total_stock * daysBack
            $maxCapacityUnitDays = $item->total_stock * $daysBack;
            $utilizationRate = $maxCapacityUnitDays > 0
                ? round(($totalRentedUnitDays / $maxCapacityUnitDays) * 100, 1)
                : 0;

            $results->push([
                'item_id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'total_stock' => $item->total_stock,
                'rented_unit_days' => $totalRentedUnitDays,
                'max_capacity_unit_days' => $maxCapacityUnitDays,
                'utilization_rate' => min(100.0, $utilizationRate),
            ]);
        }

        return $results->sortByDesc('utilization_rate')->values();
    }

    /**
     * Pelanggan Paling Sering Menyewa (Top Loyal Customers).
     */
    public function getTopCustomers(int $limit = 10): Collection
    {
        return DB::table('rentals')
            ->join('customers', 'customers.id', '=', 'rentals.customer_id')
            ->whereIn('rentals.status', ['dipinjam', 'dikembalikan'])
            ->select(
                'customers.id',
                'customers.name',
                'customers.phone',
                DB::raw('COUNT(rentals.id) as total_sewa'),
                DB::raw('SUM(rentals.rental_total + rentals.late_fee + rentals.damage_fee) as total_belanja')
            )
            ->groupBy('customers.id', 'customers.name', 'customers.phone')
            ->orderByDesc('total_sewa')
            ->limit($limit)
            ->get();
    }

    /**
     * Panel Insight Cerdas Berbasis Aturan (Rule-Based Insights) Bagian 5.7.
     * Menganalisis kondisi data aktual untuk menghasilkan saran bisnis yang dapat ditindaklanjuti.
     */
    public function getBusinessInsights(): array
    {
        $insights = [];

        // 1. Cek Alat Terlaris dengan Utilisasi Tinggi
        $topItems = $this->getTopRentedItems(3);
        if ($topItems->isNotEmpty()) {
            $bestItem = $topItems->first();
            $insights[] = [
                'type' => 'success',
                'title' => "Produk Primadona: {$bestItem->name} ({$bestItem->code})",
                'message' => "Telah disewa sebanyak {$bestItem->total_disewa} unit dari {$bestItem->jumlah_transaksi} transaksi sewa. Pertahankan ketersediaan unit dan pertimbangkan menambah stok cadangan.",
            ];
        }

        // 2. Cek Pola Hari Ramai (Akhir Pekan vs Hari Kerja)
        $busyDays = $this->getBusyDayPatterns();
        $weekendTx = $busyDays->where('is_weekend', true)->sum('jumlah_transaksi');
        $weekdayTx = $busyDays->where('is_weekend', false)->sum('jumlah_transaksi');

        if ($weekendTx > $weekdayTx) {
            $insights[] = [
                'type' => 'info',
                'title' => 'Pola Lonjakan Akhir Pekan (Jumat - Minggu)',
                'message' => "Aktivitas peminjaman terkonsentrasi di akhir pekan ({$weekendTx} transaksi) dibandingkan hari kerja ({$weekdayTx} transaksi). Pastikan tim konter siaga penuh pada Jumat sore dan Senin pagi saat gelombang pengembalian alat.",
            ];
        }

        // 3. Cek Alat dengan Frekuensi Kerusakan Tertinggi
        $damagedItems = $this->getItemDamageFrequency();
        if ($damagedItems->isNotEmpty()) {
            $mostDamaged = $damagedItems->first();
            if ($mostDamaged->kali_rusak >= 2) {
                $insights[] = [
                    'type' => 'warning',
                    'title' => "Tingkat Kerusakan Tinggi: {$mostDamaged->name}",
                    'message' => "Item ini telah tercatat mengalami kerusakan sebanyak {$mostDamaged->kali_rusak} kali. Disarankan memberikan briefing cara pakai saat serah terima barang kepada pelanggan.",
                ];
            }
        }

        // 4. Cek Antrean Servis / Alat Rusak Saat Ini
        $totalDamagedStock = (int) Item::sum('damaged_stock');
        if ($totalDamagedStock > 0) {
            $insights[] = [
                'type' => 'danger',
                'title' => "{$totalDamagedStock} Unit Alat Perlu Penanganan Perbaikan",
                'message' => "Terdapat {$totalDamagedStock} unit alat pendakian yang saat ini berstatus rusak dan tidak bisa disewakan. Segera proses reparasi di menu Perbaikan Alat agar kembali menjadi stok siap pakai.",
            ];
        } else {
            $insights[] = [
                'type' => 'success',
                'title' => 'Seluruh Inventaris Siap Pakai',
                'message' => 'Tidak ada antrean alat rusak saat ini. Semua unit fisik berada dalam kondisi prima untuk disewakan.',
            ];
        }

        return $insights;
    }
}
