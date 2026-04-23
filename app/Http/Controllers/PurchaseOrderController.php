<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\VendorItem;
use App\Models\Vendor;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        try {
            return view('purchase-order.index');
        } catch (\Exception $e) {
            Log::error("PurchaseOrderController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getPurchaseOrder(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PurchaseOrder::with('vendor');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('vendor_name', function ($data) {
                        return $data->vendor ? $data->vendor->name : '-';
                    })
                    ->editColumn('total_amount', function ($data) {
                        return '£ ' . number_format((float) ($data->total_amount ?? 0), 2);
                    })
                    ->addColumn('action', function ($data) {
                        $output = '';

                        $show_url = route('purchase-order.show', encrypt($data->id));
                        $output .= '<a href="' . $show_url . '" class="btn btn-primary btn-sm me-3 mt-2" data-original-title="Edit" title="Edit"><i class="icon-base ri ri-receipt-line icon-15px"></i> </a>';

                        $delete_url = route('purchase-order.destroy', encrypt($data->id));
                        $output .= '<a href="' . $delete_url . '" class="btn btn-danger btn-sm mt-2" onclick="return confirm(\'Are you sure you want to delete this?\')" data-original-title="Delete" title="Delete"><i class="icon-base ri ri-delete-bin-6-line icon-15px"></i></a>';

                        return $output;
                    })
                    ->rawColumns(['total_amount', 'action'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            Log::error("PurchaseOrderController : getPurchaseOrder", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getVendorItems(Request $request)
    {
        try {
            $vendorId = $request->vendor_id;
            $vendorItems = VendorItem::where('vendor_id', $vendorId)->with('item')->get();
            $items = $vendorItems->map(function ($vendorItem) {
                return $vendorItem->item;
            });
            return response()->json($items);
        } catch (\Exception $e) {
            Log::error("PurchaseOrderController : getVendorItems", ["Exception" => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            $vendors = Vendor::orderBy("id", "desc")->get();
            $items = Item::orderBy("id", "desc")->get();
            return view('purchase-order.create', compact('vendors', 'items'));
        } catch (\Exception $e) {
            Log::error("PurchaseOrderController : create", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'vendor' => 'required|exists:vendors,id',
                'po_number' => 'required|string|max:255',
                'date' => 'required|date',
                'tax_percentage' => 'nullable|numeric|min:0|max:100',

                'item.*' => 'required|exists:items,id',
                'quantity.*' => 'required|numeric|min:1',
                'rate.*' => 'required|numeric|min:0',
                'amount.*' => 'required|numeric|min:0',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                $errorMessage = implode(", ", $errors);
                return redirect()->back()->with('error', $errorMessage);
            }

            DB::beginTransaction();
            $data = [
                'vendor_id' => $request->vendor,
                'po_number' => $request->po_number,
                'date' => $request->date,
                'tax_percentage' => $request->tax_percentage ?? 0,
                'tax_amount' => $request->tax_amount ?? 0,
                'total_amount' => $request->net_amount,
            ];

            $PurchaseOrder = PurchaseOrder::create($data);
            foreach ($request->item as $key => $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $PurchaseOrder->id,
                    'item_id' => $item,
                    'quantity' => $request->quantity[$key],
                    'purchase_price' => $request->rate[$key],
                    'total_price' => $request->amount[$key],
                ]);

                // Fetch the item to update stock
                $itemModel = Item::find($item);
                if ($itemModel) {
                    $qty = (int) $request->quantity[$key];
                    $stockBefore = (int) $itemModel->available_stock;
                    $stockAfter = $stockBefore + $qty;

                    // Create Stock Movement record
                    StockMovement::create([
                        'item_id' => $item,
                        'user_id' => auth()->id(),
                        'movement_type' => 'purchase_received',
                        'quantity' => $qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'purchase_order_id' => $PurchaseOrder->id,
                        'notes' => 'Purchase Order ' . $request->po_number,
                    ]);

                    // Update Item Stock
                    $itemModel->available_stock = $stockAfter;
                    $itemModel->total_stock = (int) $itemModel->total_stock + $qty;
                    $itemModel->save();
                }
            }
            DB::commit();
            // Store logic here

            return redirect()->route('purchase-order.index')->with('success', 'Purchase Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("PurchaseOrderController : store", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $purchase_inventory_id = decrypt($id);
            $purchase_inventory = PurchaseOrder::with('items')->findOrFail($purchase_inventory_id);
            $vendors = Vendor::all();
            $items = Item::get();

            return view('purchase-order.show', compact('purchase_inventory', 'vendors', 'items'));
        } catch (\Exception $e) {
            Log::error("PurchaseInventoryController : show", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $purchase_order_id = decrypt($id);
            $purchaseOrder = PurchaseOrder::with(['items', 'stockMovements'])->findOrFail($purchase_order_id);

            // Step 1: Reverse stock for each item in the purchase order
            foreach ($purchaseOrder->items as $poItem) {
                $item = Item::find($poItem->item_id);

                if ($item) {
                    $quantity = (int) $poItem->quantity;

                    // Reverse the stock - subtract the quantity that was added
                    $item->total_stock = (int) $item->total_stock - $quantity;
                    $item->available_stock = (int) $item->available_stock - $quantity;

                    // Ensure stock doesn't go negative
                    if ($item->total_stock < 0) {
                        $item->total_stock = 0;
                    }
                    if ($item->available_stock < 0) {
                        $item->available_stock = 0;
                    }

                    $item->save();

                    Log::info("Stock reversed for item {$item->id}: -{$quantity} units");
                }
            }

            // Step 2: Delete all stock movements related to this purchase order
            $deletedMovements = StockMovement::where('purchase_order_id', $purchase_order_id)->delete();
            Log::info("Deleted {$deletedMovements} stock movement records for PO {$purchase_order_id}");

            // Step 3: Delete all purchase order items
            PurchaseOrderItem::where('purchase_order_id', $purchase_order_id)->delete();

            // Step 4: Delete the purchase order itself
            $purchaseOrder->delete();

            DB::commit();

            return redirect()->route('purchase-order.index')->with('success', 'Purchase Order deleted successfully and stock reversed.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("PurchaseOrderController : destroy", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error deleting Purchase Order: ' . $e->getMessage());
        }
    }
}
