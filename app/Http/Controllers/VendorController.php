<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class VendorController extends Controller
{
    public function index()
    {
        try {
            return view('vendor.index');
        } catch (\Exception $e) {
            Log::error("VendorController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getVendor(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Vendor::query();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($data) {
                        return '<span class="badge rounded-pill bg-label-' . ($data->status == 1 ? 'success' : 'danger') . ' me-1">' . ($data->status == 1 ? 'Active' : 'InActive') . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $output = '';
                        $items_url = route('vendor.items.index', encrypt($data->id));
                        $output .= '<a href="' . $items_url . '" class="btn btn-info btn-sm me-3 mt-2" title="Items"><i class="icon-base ri ri-list-check icon-15px"></i></a>';

                        $edit_url = route('vendor.edit', encrypt($data->id));
                        $output .= '<a  href="' . $edit_url . '" class="btn btn-primary btn-sm me-3 mt-2" data-original-title="Edit" title="Edit"><i class="icon-base ri ri-pencil-line icon-15px"></i> </a>';

                        $delete_url = route('vendor.destroy', encrypt($data->id));
                        $output .= '<a  href="' . $delete_url . '" class="btn btn-danger btn-sm mt-2" onclick="return confirm(\'Are you sure you want to delete this?\')" data-original-title="Delete" title="Delete"><i class="icon-base ri ri-delete-bin-6-line icon-15px"></i></a>';

                        return $output;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            Log::error("VendorController : getVendor", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create()
    {
        try {
            $lastVendor = Vendor::orderBy('vendor_id', 'desc')->first();
            $next = $lastVendor ? intval($lastVendor->vendor_id) + 1 : 1;
            $vendor_id = str_pad($next, 4, '0', STR_PAD_LEFT);

            return view('vendor.create', compact('vendor_id'));
        } catch (\Exception $e) {
            Log::error("VendorController : create", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'vendor_id' => 'required|unique:vendors,vendor_id',
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'number' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'status' => 'required|boolean',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                $errorMessage = implode(", ", $errors);
                return redirect()->back()->with('error', $errorMessage);
            }

            $data = [
                'vendor_id' => $request->vendor_id,
                'name' => $request->name,
                'email' => $request->email,
                'number' => $request->number,
                'address' => $request->address,
                'status' => $request->status,
            ];

            $vendor = Vendor::create($data);

            if ($vendor) {
                return redirect()->route('vendor.index')->with('success', 'New Vendor created successfully.');
            } else {
                return redirect()->route('vendor.index')->with('error', 'Error creating Vendor.');
            }

        } catch (\Exception $e) {
            Log::error("VendorController : store", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $vendor_id = decrypt($id);
            $vendor = Vendor::where('id', $vendor_id)->first();

            return view('vendor.create', compact('vendor'));
        } catch (\Exception $e) {
            Log::error("VendorController : edit", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $vendor_id = decrypt($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'number' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'status' => 'required|boolean',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                $errorMessage = implode(", ", $errors);
                return redirect()->back()->with('error', $errorMessage);
            }

            $vendor = Vendor::find($vendor_id);

            if (!$vendor) {
                return redirect()->route('vendor.index')->with('error', 'Vendor not found.');
            }

            $data = $request->only(['name', 'email', 'number', 'address', 'status']);

            if ($vendor->update($data)) {
                return redirect()->route('vendor.index')->with('success', 'Vendor updated successfully.');
            } else {
                return redirect()->route('vendor.index')->with('error', 'Error updating Vendor.');
            }

        } catch (\Exception $e) {
            Log::error("VendorController : update", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $vendor_id = decrypt($id);

            $vendor = Vendor::find($vendor_id);

            if (!$vendor) {
                return redirect()->route('vendor.create')->with('error', 'Vendor not found.');
            }

            $vendor->delete();

            return redirect()->route('vendor.create')->with('success', 'Vendor deleted successfully.');

        } catch (\Exception $e) {
            Log::error("VendorController : destroy", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
