<?php

namespace App\Http\Controllers;

use App\Models\AmazonStockMovement;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class AmazonStockMovementController extends Controller
{
    public function index()
    {
        try {
            $items = Item::orderBy('name', 'asc')->get();

            return view('amazon-stock-movements.index', compact('items'));
        } catch (\Exception $e) {
            Log::error('AmazonStockMovementController : index', ['Exception' => $e->getMessage()]);

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getAmazonStockMovements(Request $request)
    {
        try {
            if (!$request->ajax()) {
                abort(404);
            }

            $data = AmazonStockMovement::with('item');

            if ($request->filled('item_id')) {
                $data->where('item_id', $request->item_id);
            }

            if ($request->filled('movement_direction')) {
                $data->where('movement_direction', $request->movement_direction);
            }

            if ($request->filled('start_date')) {
                $data->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $data->whereDate('created_at', '<=', $request->end_date);
            }

            $data->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('item_name', function ($data) {
                    return $data->item?->name ?? '-';
                })
                ->addColumn('item_sku', function ($data) {
                    return $data->sku ?: ($data->item?->sku ?? '-');
                })
                ->addColumn('asin', function ($data) {
                    return $data->asin ?: ($data->item?->asin ?? '-');
                })
                ->addColumn('movement_direction_badge', function ($data) {
                    $color = $data->movement_direction === 'in' ? 'success' : 'danger';

                    return '<span class="badge rounded-pill bg-label-' . $color . ' me-1">' . strtoupper($data->movement_direction) . '</span>';
                })
                ->addColumn('quantity', function ($data) {
                    $class = $data->movement_direction === 'in' ? 'text-success' : 'text-danger';
                    $prefix = $data->movement_direction === 'in' ? '+' : '-';

                    return '<span class="' . $class . ' fw-semibold">' . $prefix . (int) $data->quantity . '</span>';
                })
                ->addColumn('stock_info', function ($data) {
                    return '<div style="font-size: 13px; line-height: 1.6;">' .
                        'Before: ' . (int) $data->stock_before . '<br/>' .
                        'After: ' . (int) $data->stock_after .
                        '</div>';
                })
                ->addColumn('created_at', function ($data) {
                    return $data->created_at ? date('d/m/Y h:i A', strtotime($data->created_at)) : '-';
                })
                ->addColumn('source', function ($data) {
                    return $data->source ?: '-';
                })
                ->addColumn('notes', function ($data) {
                    return $data->notes ?: '-';
                })
                ->rawColumns(['movement_direction_badge', 'quantity', 'stock_info'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('AmazonStockMovementController : getAmazonStockMovements', ['Exception' => $e->getMessage()]);

            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
