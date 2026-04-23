<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class StockMovementController extends Controller
{
    public function index()
    {
        try {
            $items = Item::orderBy('name', 'asc')->get();
            return view('stock-movements.index', compact('items'));
        } catch (\Exception $e) {
            Log::error("StockMovementController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getStockMovements(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = StockMovement::with('item', 'purchaseOrder');

                // Filter by item
                if ($request->has('item_id') && !empty($request->item_id)) {
                    $data->where('item_id', $request->item_id);
                }

                // Filter by date range
                if ($request->has('start_date') && !empty($request->start_date)) {
                    $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', $request->start_date)->startOfDay();
                    $data->whereDate('created_at', '>=', $startDate);
                }

                if ($request->has('end_date') && !empty($request->end_date)) {
                    $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', $request->end_date)->endOfDay();
                    $data->whereDate('created_at', '<=', $endDate);
                }

                $data->orderBy('created_at', 'desc');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('item_name', function ($data) {
                        return $data->item ? $data->item->name : '-';
                    })
                    ->addColumn('item_sku', function ($data) {
                        return $data->item ? $data->item->sku : '-';
                    })
                    ->addColumn('movement_type', function ($data) {
                        $typeColors = [
                            'amazon_sync' => 'info',
                            'sale' => 'danger',
                            'purchase_received' => 'success',
                            'adjustment' => 'warning',
                            'return' => 'secondary',
                            'damage' => 'dark',
                            'transfer' => 'primary'
                        ];
                        $color = $typeColors[$data->movement_type] ?? 'dark';
                        return '<span class="badge rounded-pill bg-label-' . $color . ' me-1">' . ucwords(str_replace('_', ' ', $data->movement_type)) . '</span>';
                    })
                    ->addColumn('quantity', function ($data) {
                        $class = $data->quantity > 0 ? 'text-success' : 'text-danger';
                        return '<span class="' . $class . ' fw-semibold">' . ($data->quantity > 0 ? '+' : '') . $data->quantity . '</span>';
                    })
                    ->addColumn('stock_info', function ($data) {
                        return '<div style="font-size: 13px; line-height: 1.6;">' .
                            'Before: ' . $data->stock_before . '<br/>' .
                            'After: ' . $data->stock_after .
                            '</div>';
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at ? date('d/m/Y h:i A', strtotime($data->created_at)) : '-';
                    })
                    ->addColumn('notes', function ($data) {
                        return !empty($data->notes) ? $data->notes : '-';
                    })
                    ->rawColumns(['movement_type', 'quantity', 'stock_info'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            Log::error("StockMovementController : getStockMovements", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
