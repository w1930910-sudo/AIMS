<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index()
    {
        try {
            if (Auth::check()) {
                return redirect()->intended('dashboard')->with('success', 'Signed in successfully.');
            }
            return view('auth.login');
        } catch (\Exception $e) {
            Log::error("AuthController : index", ['Exception' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function loginSubmit(Request $request)
    {
        try {
            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($request->only('email', 'password'))) {
                $request->session()->regenerate();

                return redirect()->intended('dashboard')
                    ->with('success', 'Signed in successfully.');
            }

            return back()->withErrors([
                'email' => 'Invalid login credentials.',
            ])->onlyInput('email');

        } catch (\Exception $e) {
            dd($e);
            Log::error("AuthController : loginSubmit", ['Exception' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function dashboard()
    {
        try {
            $today = Carbon::today()->toDateString();
            $lowStockLimit = $this->getLowStockAlertLimit();

            $todayOrdersQuery = Order::query()->whereRaw('LEFT(PurchaseDate, 10) = ?', [$today]);

            $stats = [
                'total_items' => Item::count(),
                'active_items' => Item::where('status', 1)->count(),
                'total_orders' => Order::count(),
                'today_orders' => (clone $todayOrdersQuery)->count(),
                'total_shipped_orders' => Order::where('OrderStatus', 'Shipped')->count(),
                'today_shipped_orders' => Order::where('OrderStatus', 'Shipped')
                    ->where(function ($query) use ($today) {
                        $query->whereRaw('LEFT(LatestShipDate, 10) = ?', [$today])
                            ->orWhereRaw('LEFT(LastUpdateDate, 10) = ?', [$today]);
                    })
                    ->count(),
                'pending_orders' => Order::whereIn('OrderStatus', ['Pending', 'Unshipped'])->count(),
                'synced_orders' => Order::where('is_item_sync', 1)->count(),
                'unsynced_orders' => Order::where('is_item_sync', 0)->count(),
                'today_revenue' => (float) ((clone $todayOrdersQuery)
                    ->selectRaw("COALESCE(SUM(CAST(COALESCE(NULLIF(OrderTotal_Amount, ''), '0') AS DECIMAL(15,2))), 0) as total")
                    ->value('total')),
                'total_units_sold' => (int) OrderItem::query()
                    ->selectRaw("COALESCE(SUM(CAST(COALESCE(NULLIF(QuantityShipped, ''), '0') AS UNSIGNED)), 0) as total")
                    ->value('total'),
                'total_amazon_stock' => (int) Item::sum('amazon_stock'),
                'total_available_stock' => (int) Item::selectRaw("COALESCE(SUM(CAST(COALESCE(NULLIF(available_stock, ''), '0') AS UNSIGNED)), 0) as total")->value('total'),
                'low_stock_items' => $lowStockLimit > 0
                    ? Item::where('amazon_stock', '<', $lowStockLimit)->count()
                    : 0,
            ];

            $topSellingItems = OrderItem::query()
                ->leftJoin('items', 'items.sku', '=', 'order_items.SellerSKU')
                ->select(
                    'items.id as item_id',
                    'items.mainImage',
                    'items.amazon_stock',
                    'order_items.SellerSKU',
                    'order_items.ASIN',
                    DB::raw('COALESCE(items.name, order_items.Title) as item_name'),
                    DB::raw("SUM(CAST(COALESCE(NULLIF(order_items.QuantityShipped, ''), '0') AS UNSIGNED)) as units_sold"),
                    DB::raw("SUM(CAST(COALESCE(NULLIF(order_items.QuantityOrdered, ''), '0') AS UNSIGNED)) as units_ordered"),
                    DB::raw('COUNT(DISTINCT order_items.AmazonOrderId) as total_orders')
                )
                ->groupBy(
                    'items.id',
                    'items.mainImage',
                    'items.amazon_stock',
                    'order_items.SellerSKU',
                    'order_items.ASIN',
                    DB::raw('COALESCE(items.name, order_items.Title)')
                )
                ->orderByDesc('units_sold')
                ->limit(5)
                ->get();

            $lowStockItems = $lowStockLimit > 0
                ? Item::query()
                    ->where('amazon_stock', '<', $lowStockLimit)
                    ->orderBy('amazon_stock')
                    ->limit(10)
                    ->get()
                : collect();

            $recentOrders = Order::query()
                ->orderBy('PurchaseDate', 'desc')
                ->limit(10)
                ->get([
                    'AmazonOrderId',
                    'PurchaseDate',
                    'OrderStatus',
                    'OrderTotal_Amount',
                    'OrderTotal_CurrencyCode',
                    'is_item_sync',
                ]);

            $orderStatusSummary = Order::query()
                ->select('OrderStatus', DB::raw('COUNT(*) as total'))
                ->groupBy('OrderStatus')
                ->orderByDesc('total')
                ->get();

            return view('dashboard', compact(
                'stats',
                'topSellingItems',
                'lowStockItems',
                'recentOrders',
                'orderStatusSummary',
                'lowStockLimit'
            ));
        } catch (\Exception $e) {
            Log::error("AuthController : dashboard", ['Exception' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function signOut(Request $request)
    {
        try {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('login')->with('success', 'You have been logged out successfully.');
        } catch (\Exception $e) {
            Log::error("AuthController : signOut", ['Exception' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function changePassword()
    {
        try {
            return view('auth.changePassword');
        } catch (\Exception $e) {
            Log::error("AuthController : changePassword", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function changePasswordUpdate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'password' => 'required|string|min:8',
                'confirm_password' => 'required|same:password'
            ]);
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Current password is incorrect.');
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('success', 'Password updated successfully. Please login again.');

        } catch (\Exception $e) {
            Log::error("AuthController : changePasswordUpdate", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    private function getLowStockAlertLimit(): int
    {
        return max(0, (int) Setting::where('option_key', 'low_stock_alert_limit')->value('option_value'));
    }
}
