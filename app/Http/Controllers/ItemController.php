<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        try {
            $search = trim((string) $request->get('q', ''));
            $perPage = (int) $request->get('per_page', 12);
            $allowedPerPage = [12, 24, 48, 96];
            if (!in_array($perPage, $allowedPerPage, true)) {
                $perPage = 12;
            }

            $stats = [
                'total_items' => (int) Item::count(),
                'active_items' => (int) Item::where('status', 1)->count(),
                'inactive_items' => (int) Item::where('status', 0)->count(),
                'total_amazon_stock' => (int) Item::sum('amazon_stock'),
            ];

            return view('items.index', compact('search', 'stats', 'perPage'));
        } catch (\Exception $e) {
            Log::error("ItemController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function lowStockAlerts()
    {
        try {
            $threshold = $this->getLowStockAlertLimit();
            $search = trim((string) request()->get('q', ''));
            $perPage = (int) request()->get('per_page', 12);
            $allowedPerPage = [12, 24, 48, 96];
            if (!in_array($perPage, $allowedPerPage, true)) {
                $perPage = 12;
            }

            $baseLowStockQuery = Item::query()->when(
                $threshold > 0,
                fn($query) => $query->whereRaw('CAST(amazon_stock AS SIGNED) < ?', [$threshold]),
                fn($query) => $query->whereRaw('1 = 0')
            );

            $criticalCutoff = $threshold > 1 ? max(1, (int) floor($threshold / 2)) : 0;
            $criticalItems = $criticalCutoff > 0
                ? (clone $baseLowStockQuery)->whereRaw('CAST(amazon_stock AS SIGNED) <= ?', [$criticalCutoff])->count()
                : 0;

            $stats = [
                'low_stock_items' => (clone $baseLowStockQuery)->count(),
                'critical_items' => $criticalItems,
                'total_amazon_stock' => (clone $baseLowStockQuery)->sum('amazon_stock'),
            ];

            return view('items.low-stock-alerts', compact('threshold', 'search', 'stats', 'perPage'));
        } catch (\Exception $e) {
            Log::error("ItemController : lowStockAlerts", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getItems(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Item::query()
                    ->withAvg('purchaseOrderItems as average_purchase_price', 'purchase_price')
                    ->latest('id');

                return DataTables::of($data)
                    ->filter(function (Builder $query) use ($request) {
                        $keyword = $this->getItemSearchKeyword($request);
                        if ($keyword === '') {
                            return;
                        }

                        $this->applyItemSearchFilter($query, $keyword);
                    })
                    ->addIndexColumn()
                    ->addColumn('image_url', function ($data) {
                        return $data->mainImage;
                    })
                    ->addColumn('detail_url', function ($data) {
                        return route('items.show', encrypt($data->id));
                    })
                    ->addColumn('item_status', function ($data) {
                        return (int) ($data->status ?? 0);
                    })
                    ->addColumn('image', function ($data) {
                        return '<img src="' . $data->mainImage . '" alt="Item Image" class="rounded-circle" width="50" height="50"/>';
                    })
                    ->addColumn('asin', function ($data) {
                        return $data->asin ?? '-';
                    })
                    ->addColumn('amazon_stock', function ($data) {
                        return (int) ($data->amazon_stock ?? 0);
                    })
                    ->addColumn('inventory', function ($data) {
                        $totalStock = (int) ($data->total_stock ?? 0);
                        $soldStock = (int) ($data->sell_stock ?? 0);
                        $availableStock = (int) ($data->available_stock ?? 0);
                        $amazonStock = (int) ($data->amazon_stock ?? 0);
                        return '<div style="font-size: 13px; line-height: 1.6;">' .
                            'Total Stock = ' . $totalStock . '<br/>' .
                            'Sold Stock = ' . $soldStock . '<br/>' .
                            'Available Stock = ' . $availableStock . '<br/>' .
                            'Amazon Stock = ' . $amazonStock .
                            '</div>';
                    })
                    ->addColumn('average_purchase_price', function ($data) {
                        return (float) ($data->average_purchase_price ?? 0);
                    })
                    ->addColumn('total_stock', function ($data) {
                        return (int) ($data->total_stock ?? 0);
                    })
                    ->addColumn('sell_stock', function ($data) {
                        return (int) ($data->sell_stock ?? 0);
                    })
                    ->addColumn('available_stock', function ($data) {
                        return (int) ($data->available_stock ?? 0);
                    })
                    ->addColumn('status', function ($data) {
                        return '<span class="badge rounded-pill bg-label-' . ($data->status == 1 ? 'success' : 'danger') . ' me-1">' . ($data->status == 1 ? 'Active' : 'InActive') . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $showUrl = route('items.show', encrypt($data->id));
                        return '<a href="' . $showUrl . '" class="btn btn-primary btn-sm mt-2" data-original-title="View" title="View"><i class="icon-base ri ri-eye-line icon-15px"></i></a>';
                    })
                    ->rawColumns(['action', 'status', 'image', 'inventory'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            Log::error("ItemController : getItems", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getLowStockItems(Request $request)
    {
        try {
            if ($request->ajax()) {
                $threshold = $this->getLowStockAlertLimit();
                $criticalCutoff = $threshold > 1 ? max(1, (int) floor($threshold / 2)) : 0;

                $data = Item::query()
                    ->withAvg('purchaseOrderItems as average_purchase_price', 'purchase_price')
                    ->when(
                        $threshold > 0,
                        fn($query) => $query->whereRaw('CAST(amazon_stock AS SIGNED) < ?', [$threshold]),
                        fn($query) => $query->whereRaw('1 = 0')
                    )
                    ->orderByRaw('CAST(amazon_stock AS SIGNED) asc');

                return DataTables::of($data)
                    ->filter(function (Builder $query) use ($request) {
                        $keyword = $this->getItemSearchKeyword($request);
                        if ($keyword === '') {
                            return;
                        }

                        $this->applyItemSearchFilter($query, $keyword);
                    })
                    ->addIndexColumn()
                    ->addColumn('image', function ($data) {
                        return '<img src="' . $data->mainImage . '" alt="Item Image" class="rounded-circle" width="50" height="50"/>';
                    })
                    ->addColumn('asin', function ($data) {
                        return $data->asin ?? '-';
                    })
                    ->addColumn('image_url', function ($data) {
                        return $data->mainImage;
                    })
                    ->addColumn('detail_url', function ($data) {
                        return route('items.show', encrypt($data->id));
                    })
                    ->addColumn('item_status', function ($data) {
                        return (int) ($data->status ?? 0);
                    })
                    ->addColumn('average_purchase_price', function ($data) {
                        return (float) ($data->average_purchase_price ?? 0);
                    })
                    ->addColumn('available_stock', function ($data) {
                        return (int) ($data->available_stock ?? 0);
                    })
                    ->addColumn('total_stock', function ($data) {
                        return (int) ($data->total_stock ?? 0);
                    })
                    ->addColumn('amazon_stock', function ($data) {
                        return (int) ($data->amazon_stock ?? 0);
                    })
                    ->addColumn('is_critical', function ($data) use ($criticalCutoff) {
                        if ($criticalCutoff <= 0) {
                            return false;
                        }
                        return (int) ($data->amazon_stock ?? 0) <= $criticalCutoff;
                    })
                    ->addColumn('short_by', function ($data) use ($threshold) {
                        $amazonStock = (int) ($data->amazon_stock ?? 0);
                        return max(0, $threshold - $amazonStock);
                    })
                    ->addColumn('status', function ($data) {
                        return '<span class="badge rounded-pill bg-label-' . ($data->status == 1 ? 'success' : 'danger') . ' me-1">' . ($data->status == 1 ? 'Active' : 'InActive') . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $showUrl = route('items.show', encrypt($data->id));
                        return '<a href="' . $showUrl . '" class="btn btn-primary btn-sm mt-2" data-original-title="View" title="View"><i class="icon-base ri ri-eye-line icon-15px"></i></a>';
                    })
                    ->rawColumns(['action', 'status', 'image'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            Log::error("ItemController : getLowStockItems", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $itemId = decrypt($id);
            $item = Item::with(['vendorItems.vendor', 'purchaseOrderItems'])->findOrFail($itemId);
            return view('items.show', compact('item'));
        } catch (\Exception $e) {
            Log::error("ItemController : show", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    private function getLowStockAlertLimit(): int
    {
        return max(0, (int) Setting::where('option_key', 'low_stock_alert_limit')->value('option_value'));
    }

    private function getItemSearchKeyword(Request $request): string
    {
        return trim((string) $request->input('search.value', $request->input('q', '')));
    }

    private function applyItemSearchFilter(Builder $query, string $keyword): void
    {
        $normalizedKeyword = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $keyword) ?? '');
        $likeKeyword = '%' . $keyword . '%';

        $query->where(function (Builder $searchQuery) use ($likeKeyword, $normalizedKeyword) {
            $searchQuery->where('name', 'like', $likeKeyword)
                ->orWhere('sku', 'like', $likeKeyword)
                ->orWhere('asin', 'like', $likeKeyword);

            if ($normalizedKeyword !== '') {
                $searchQuery->orWhereRaw(
                    "REPLACE(REPLACE(UPPER(COALESCE(asin, '')), '-', ''), ' ', '') LIKE ?",
                    ['%' . $normalizedKeyword . '%']
                );
            }
        });
    }
}
