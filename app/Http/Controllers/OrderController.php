<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index()
    {
        try {
            return view('orders.index');
        } catch (\Exception $e) {
            Log::error("OrderController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getOrders(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Order::orderBy('PurchaseDate', 'desc');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('order_id', function ($data) {
                        return $data->AmazonOrderId ?? "-";
                    })
                    ->addColumn('purchase_date', function ($data) {
                        return $data->PurchaseDate ? date('d/m/Y h:i A', strtotime($data->PurchaseDate)) : '-';
                    })
                    ->addColumn('order_total_amount', function ($data) {
                        return !empty($data->OrderTotal_Amount) ? '£' . $data->OrderTotal_Amount : '-';
                    })
                    ->addColumn('status', function ($data) {
                        return match ($data->OrderStatus) {
                            'Shipped' => '<span class="badge rounded-pill bg-label-success me-1">Shipped</span>',
                            'Pending' => '<span class="badge rounded-pill bg-label-warning me-1">Pending</span>',
                            'Canceled' => '<span class="badge rounded-pill bg-label-danger me-1">Canceled</span>',
                            'Unshipped' => '<span class="badge rounded-pill bg-label-secondary me-1">Unshipped</span>',
                            default => '<span class="badge rounded-pill bg-label-dark me-1">Unknown</span>',
                        };
                    })
                    ->addColumn('action', function ($data) {
                        $output = '';
                        if ($data->is_item_sync == 1) {
                            $show_url = route('orders.show', encrypt($data->id));
                            $output .= '<a  href="' . $show_url . '" class="btn btn-primary btn-sm me-3 mt-2" data-original-title="Edit" title="Edit"><i class="icon-base ri ri-eye-line icon-15px"></i> </a>';
                        }
                        return $output;
                    })
                    ->rawColumns(['order_id', 'purchase_date', 'order_total_amount', 'status', 'action'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            Log::error("OrderController : getOrders", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $id = decrypt($id);
            $order = Order::with('items')->findOrFail($id);
            return view('orders.show', compact('order'));
        } catch (\Exception $e) {
            Log::error("OrderController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function printInvoice(Request $request, $id)
    {
        try {
            $id = decrypt($id);
            $order = Order::with('items')->findOrFail($id);

            $pdf = Pdf::loadView('orders.pdf', compact('order'))->setPaper('a4', 'portrait');
            $fileName = 'order-invoice-' . ($order->AmazonOrderId ?? $order->id) . '.pdf';

            return $pdf->stream($fileName);
        } catch (\Exception $e) {
            Log::error("OrderController : printInvoice", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
