<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Rental;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    /**
     * Tampilkan antarmuka dasbor utama sistem (adaptif untuk Admin & Staf).
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::user()->isCustomer()) {
            return redirect()->route('my.bookings.index');
        }

        $metrics = $this->analyticsService->getSummaryMetrics();
        $insights = $this->analyticsService->getBusinessInsights();

        // 6 Transaksi rental terbaru
        $recentRentals = Rental::with(['customer', 'creator', 'items.item'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        // Daftar alat yang sedang membutuhkan perbaikan/servis
        $damagedItems = Item::where('damaged_stock', '>', 0)
            ->with('category')
            ->orderByDesc('damaged_stock')
            ->limit(5)
            ->get();

        // Mini chart data pendapatan 6 bulan terakhir (khusus Admin)
        $monthlyRevenue = Auth::user()->role === 'admin'
            ? $this->analyticsService->getMonthlyRevenue(6)
            : collect();

        return view('dashboard', compact(
            'metrics',
            'insights',
            'recentRentals',
            'damagedItems',
            'monthlyRevenue'
        ));
    }
}
