<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Vendor;
use App\Models\VendorItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class VendorItemController extends Controller
{
    public function index($id)
    {
        try {
            $vendorId = decrypt($id);
            $vendor = Vendor::findOrFail($vendorId);

            // Get IDs of items already assigned to this vendor
            $assignedItemIds = VendorItem::where('vendor_id', $vendorId)->pluck('item_id');

            // Fetch only items that are NOT in the assigned list
            $items = Item::whereNotIn('id', $assignedItemIds)->get();

            // We can fetch vendor items here or via AJAX for DataTable. 
            // Given the requirement for a form and table on the same page, sending data to view is easiest.
            $vendorItems = VendorItem::where('vendor_id', $vendorId)->with('item')->get();

            return view('vendor.items', compact('vendor', 'items', 'vendorItems'));
        } catch (\Exception $e) {
            Log::error("VendorItemController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request, $id)
    {
        try {
            $vendorId = decrypt($id);

            $validator = Validator::make($request->all(), [
                'item_id' => 'required|exists:items,id',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Check if already exists
            $exists = VendorItem::where('vendor_id', $vendorId)
                ->where('item_id', $request->item_id)
                ->exists();

            if ($exists) {
                return redirect()->back()->with('error', 'Item already assigned to this vendor.');
            }

            VendorItem::create([
                'vendor_id' => $vendorId,
                'item_id' => $request->item_id,
            ]);

            return redirect()->back()->with('success', 'Item assigned to vendor successfully.');

        } catch (\Exception $e) {
            Log::error("VendorItemController : store", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $vendorItemId = decrypt($id);
            $vendorItem = VendorItem::findOrFail($vendorItemId);
            $vendorItem->delete();

            return redirect()->back()->with('success', 'Item removed from vendor successfully.');
        } catch (\Exception $e) {
            Log::error("VendorItemController : destroy", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
