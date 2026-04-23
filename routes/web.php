<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AmazonStockMovementController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorItemController;
use Illuminate\Support\Facades\Route;

// All Cron Jobs
Route::get('cron-master-sync', [CronController::class, 'runMasterCron'])->name('cron.master.sync');
Route::get('cron-get-all-item', [CronController::class, 'getAllItem'])->name('cron.get.all.item');
Route::get('cron-get-all-inventory', [CronController::class, 'getAllInventory'])->name('cron.get.all.inventory');

Route::get('cron-get-order', [CronController::class, 'getOrder'])->name('cron.get.order');
Route::get('cron-get-order-items', [CronController::class, 'getOrderItems'])->name('cron.get.order.items');

// Login
Route::get('/', function () {
    if (isset(auth()->user()->name)) {
        return redirect()->intended('dashboard')->withSuccess('Signed in');
    } else {
        return redirect()->route('login');
    }
});

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login-submit', [AuthController::class, 'loginSubmit'])->name('login.submit');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard.index');

    // Item
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/getItems', [ItemController::class, 'getItems'])->name('getItems');
    Route::get('/items/show/{id}', [ItemController::class, 'show'])->name('items.show');
    Route::get('/low-stock-alerts', [ItemController::class, 'lowStockAlerts'])->name('items.low-stock-alerts');
    Route::get('/getLowStockItems', [ItemController::class, 'getLowStockItems'])->name('getLowStockItems');

    // Vendor
    Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.index');
    Route::get('/getVendor', [VendorController::class, 'getVendor'])->name('getVendor');
    Route::get('/vendor/create', [VendorController::class, 'create'])->name('vendor.create');
    Route::post('/vendor/store', [VendorController::class, 'store'])->name('vendor.store');
    Route::get('/vendor/edit/{id}', [VendorController::class, 'edit'])->name('vendor.edit');
    Route::post('/vendor/update/{id}', [VendorController::class, 'update'])->name('vendor.update');
    Route::get('/vendor/destroy/{id}', [VendorController::class, 'destroy'])->name('vendor.destroy');

    // Vendor Items
    Route::get('/vendor/{id}/items', [VendorItemController::class, 'index'])->name('vendor.items.index');
    Route::post('/vendor/{id}/items', [VendorItemController::class, 'store'])->name('vendor.items.store');
    Route::get('/vendor-items/destroy/{id}', [VendorItemController::class, 'destroy'])->name('vendor.items.destroy');

    // Purchase Order
    Route::get('/purchase-order', [PurchaseOrderController::class, 'index'])->name('purchase-order.index');
    Route::get('/purchase-order/get-vendor-items', [PurchaseOrderController::class, 'getVendorItems'])->name('purchase-order.get-vendor-items');
    Route::get('/getPurchaseOrder', [PurchaseOrderController::class, 'getPurchaseOrder'])->name('getPurchaseOrder');
    Route::get('/purchase-order/create', [PurchaseOrderController::class, 'create'])->name('purchase-order.create');
    Route::post('/purchase-order/store', [PurchaseOrderController::class, 'store'])->name('purchase-order.store');
    Route::get('/purchase-order/show/{id}', [PurchaseOrderController::class, 'show'])->name('purchase-order.show');
    Route::get('/purchase-order/destroy/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase-order.destroy');

    //Amazon Order
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/getOrders', [OrderController::class, 'getOrders'])->name('getOrders');
    Route::get('/orders/show/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/print/{id}', [OrderController::class, 'printInvoice'])->name('orders.print');

    // Stock Movements
    Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
    Route::get('/getStockMovements', [StockMovementController::class, 'getStockMovements'])->name('getStockMovements');

    // Amazon Stock Movements
    Route::get('/amazon-stock-movements', [AmazonStockMovementController::class, 'index'])->name('amazon-stock-movements.index');
    Route::get('/getAmazonStockMovements', [AmazonStockMovementController::class, 'getAmazonStockMovements'])->name('getAmazonStockMovements');

    // Change Password
    Route::get('change-password', [AuthController::class, 'changePassword'])->name('password.change');
    Route::post('change-password', [AuthController::class, 'changePasswordUpdate'])->name('password.update');

    // Setting
    Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('setting/store', [SettingController::class, 'store'])->name('setting.store');

    // Logout
    Route::get('logout', [AuthController::class, 'signOut'])->name('logout');
});
