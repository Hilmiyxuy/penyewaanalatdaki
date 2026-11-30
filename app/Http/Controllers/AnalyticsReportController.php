<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\View\View;

class AnalyticsReportController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    /**
     * Tampilkan halaman analisis deskriptif dan visualisasi data bisnis (Bagian 5.7).
     */
    public function index(): View
    {
        $metrics = $this->analyticsService->getSummaryMetrics();
        $topItems = $this->analyticsService->getTopRentedItems(10);
        $monthlyRevenue = $this->analyticsService->getMonthlyRevenue(6);
        $categoryRevenue = $this->analyticsService->getCategoryRevenue();
        $damageFrequency = $this->analyticsService->getItemDamageFrequency();
        $busyDayPatterns = $this->analyticsService->getBusyDayPatterns();
        $utilizationRates = $this->analyticsService->getItemUtilizationRate(60);
        $topCustomers = $this->analyticsService->getTopCustomers(8);
        $insights = $this->analyticsService->getBusinessInsights();

        return view('reports.analytics', compact(
            'metrics',
            'topItems',
            'monthlyRevenue',
            'categoryRevenue',
            'damageFrequency',
            'busyDayPatterns',
            'utilizationRates',
            'topCustomers',
            'insights'
        ));
    }
}
