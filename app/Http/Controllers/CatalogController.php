<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /**
     * Tampilkan katalog publik alat pendakian gunung (disewakan).
     */
    public function index(Request $request): View
    {
        $categoryId = $request->input('category');
        $search = $request->input('search');
        $sortBy = $request->input('sort', 'default');

        $categories = Category::withCount(['items' => function ($q) {
            $q->where('is_active', true)->where('type', 'rent');
        }])->orderBy('name')->get();

        $query = Item::with('category')
            ->rentable()
            ->where('is_active', true)
            ->when($categoryId, function ($q, $cat) {
                return $q->where('category_id', $cat);
            })
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            });

        match ($sortBy) {
            'price_asc' => $query->orderBy('daily_price', 'asc'),
            'price_desc' => $query->orderBy('daily_price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->orderBy('category_id')->orderBy('name'),
        };

        $items = $query->paginate(12)->withQueryString();
        $saleItemsCount = Item::sellable()->where('is_active', true)->count();

        return view('catalog.index', compact(
            'items',
            'categories',
            'categoryId',
            'search',
            'sortBy',
            'saleItemsCount'
        ));
    }

    /**
     * Tampilkan katalog publik perlengkapan yang dijual (beli putus, bukan sewa).
     */
    public function shop(Request $request): View
    {
        $categoryId = $request->input('category');
        $search = $request->input('search');
        $sortBy = $request->input('sort', 'default');

        $categories = Category::withCount(['items' => function ($q) {
            $q->where('is_active', true)->where('type', 'sale');
        }])->whereHas('items', function ($q) {
            $q->where('is_active', true)->where('type', 'sale');
        })->orderBy('name')->get();

        $query = Item::with('category')
            ->sellable()
            ->where('is_active', true)
            ->when($categoryId, function ($q, $cat) {
                return $q->where('category_id', $cat);
            })
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            });

        match ($sortBy) {
            'price_asc' => $query->orderBy('daily_price', 'asc'),
            'price_desc' => $query->orderBy('daily_price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->orderBy('name'),
        };

        $items = $query->paginate(12)->withQueryString();
        $rentItemsCount = Item::rentable()->where('is_active', true)->count();

        return view('catalog.shop', compact(
            'items',
            'categories',
            'categoryId',
            'search',
            'sortBy',
            'rentItemsCount'
        ));
    }

    /**
     * Tampilkan formulir dan hasil pengecekan ketersediaan stok alat per rentang tanggal.
     */
    public function availability(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->addDays(2)->format('Y-m-d'));
        $categoryId = $request->input('category');
        $search = $request->input('search');

        $categories = Category::orderBy('name')->get();

        $itemsWithStock = collect();
        $duration = 0;
        $isValidDateRange = false;

        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);

            if ($end->gte($start)) {
                $isValidDateRange = true;
                $diff = (int) $start->diffInDays($end);
                $duration = $diff > 0 ? $diff : 1;

                $items = Item::with('category')
                    ->rentable()
                    ->where('is_active', true)
                    ->when($categoryId, function ($q, $cat) {
                        return $q->where('category_id', $cat);
                    })
                    ->when($search, function ($q, $search) {
                        return $q->where(function ($sub) use ($search) {
                            $sub->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                    })
                    ->orderBy('category_id')
                    ->orderBy('name')
                    ->get();

                $itemsWithStock = $items->map(function ($item) use ($startDate, $endDate) {
                    $available = $this->availabilityService->getAvailableStock($item, $startDate, $endDate);
                    $item->available_stock = $available;
                    $item->is_available = $available > 0;

                    return $item;
                });
            }
        }

        return view('catalog.availability', compact(
            'categories',
            'itemsWithStock',
            'startDate',
            'endDate',
            'duration',
            'categoryId',
            'search',
            'isValidDateRange'
        ));
    }
}
