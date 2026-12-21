<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalaryAdvanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentInvoiceController;
use App\Http\Controllers\PayrollController;

/*
|--------------------------------------------------------------------------
| GUEST ROUTES - Login
|--------------------------------------------------------------------------
| These pages are accessible without logging in.
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        LoginController::class,
        'show'
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login'
    ])->middleware('throttle:5,1')
      ->name('login.submit');

});


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES - Authentication Required
|--------------------------------------------------------------------------
| All management pages require a logged-in user.
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------
    | Home
    |--------------------------------------------------
    */

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });


    /*
    |--------------------------------------------------
    | Dashboard
    |--------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');


    /*
    |--------------------------------------------------
    | Vendors Management
    |--------------------------------------------------
    */

    Route::resource(
        'vendors',
        VendorController::class
    );

Route::resource('employees', EmployeeController::class);
Route::resource('attendances', AttendanceController::class);
Route::resource('salary-advances', SalaryAdvanceController::class);
    /*
    |--------------------------------------------------
    | Items Master
    |--------------------------------------------------
    */

    Route::resource(
        'items',
        ItemController::class
    );


    /*
    |--------------------------------------------------
    | Purchase Orders
    |--------------------------------------------------
    */

    Route::resource(
        'purchase-orders',
        PurchaseOrderController::class
    );

Route::get('/purchase-orders/{purchaseOrder}/pdf', 
[PurchaseOrderController::class, 'downloadPdf'])
    ->name('purchase-orders.pdf');

    /*
    |--------------------------------------------------
    | Goods Receiving
    |--------------------------------------------------
    */

    Route::get('/goods-receipts', [
        GoodsReceiptController::class,
        'index'
    ])->name('goods-receipts.index');

    Route::get('/goods-receipts/create', [
        GoodsReceiptController::class,
        'create'
    ])->name('goods-receipts.create');

    Route::post('/goods-receipts', [
        GoodsReceiptController::class,
        'store'
    ])->name('goods-receipts.store');

    Route::get('/goods-receipts/{goodsReceipt}', [
        GoodsReceiptController::class,
        'show'
    ])->name('goods-receipts.show');


    /*
    |--------------------------------------------------
    | Inventory Management
    |--------------------------------------------------
    */

    Route::get('/inventory', [
        InventoryController::class,
        'index'
    ])->name('inventory.index');

    Route::get('/inventory/{item}/history', [
        InventoryController::class,
        'history'
    ])->name('inventory.history');
/*
|--------------------------------------------------------------------------
| Repair Management - مرمت
|--------------------------------------------------------------------------
*/

Route::get('/repairs', [
    RepairController::class,
    'index'
])->name('repairs.index');

Route::get('/repairs/create', [
    RepairController::class,
    'create'
])->name('repairs.create');

Route::post('/repairs', [
    RepairController::class,
    'store'
])->name('repairs.store');

Route::get('/repairs/{id}', [
    RepairController::class,
    'show'
])->name('repairs.show');

Route::get('/repairs/items/{id}/receive', [
    RepairController::class,
    'receive'
])->name('repairs.receive');

Route::post('/repairs/items/{id}/receive', [
    RepairController::class,
    'storeReturn'
])->name('repairs.return.store');

    /*
    |--------------------------------------------------------------------------
    | Shipments Management
    |--------------------------------------------------------------------------
    */

    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::get('/shipments/{id}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
    Route::post('/shipments/{id}/complete', [ShipmentController::class, 'markComplete'])->name('shipments.complete');
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');
    Route::post('/shipments/{id}/packing-list', [ShipmentController::class, 'savePackingList'])
        ->name('shipments.items.store');
    Route::get('/shipments/{id}/packing-list/print', [ShipmentController::class, 'printPackingList'])
        ->name('shipments.packing-list.print');

    Route::post('/shipments/{id}/packing-list/rename', [ShipmentController::class, 'renamePackingList'])
        ->name('shipments.packing-list.rename');
    Route::post('/shipments/{id}/packing-list/customer-copy', [ShipmentController::class, 'createCustomerCopy'])
        ->name('shipments.packing-list.customer-copy');

// Shipment invoices
Route::post('/shipments/{id}/invoices/generate',
    [ShipmentInvoiceController::class, 'generate']
)->name('shipments.invoices.generate');

Route::get('/shipments/{id}/invoices',
    [ShipmentInvoiceController::class, 'index']
)->name('shipments.invoices.index');

Route::get('/shipments/{shipmentId}/invoices/{invoiceId}/edit',
    [ShipmentInvoiceController::class, 'edit']
)->name('shipments.invoices.edit');

Route::put('/shipments/{shipmentId}/invoices/{invoiceId}',
    [ShipmentInvoiceController::class, 'update']
)->name('shipments.invoices.update');


    // Printable Bank and Customer Commercial Invoice
    Route::get('/shipments/{shipmentId}/invoices/{invoiceId}/print', [
        ShipmentInvoiceController::class,
        'print'
    ])->name('shipments.invoices.print');





    /*
    |--------------------------------------------------------------------------
    | Payroll Management
    |--------------------------------------------------------------------------
    */

    Route::get('/payroll', [PayrollController::class, 'index'])
        ->name('payroll.index');

    Route::post('/payroll/generate', [PayrollController::class, 'generate'])
        ->name('payroll.generate');

    Route::post('/payroll/preview', [PayrollController::class, 'preview'])
        ->name('payroll.preview');

    Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])
        ->name('payroll.show');

    Route::post('/payroll/{payroll}/finalize', [PayrollController::class, 'finalize'])
        ->name('payroll.finalize');

    Route::get('/payroll/{payroll}/print', [PayrollController::class, 'print'])
        ->name('payroll.print');

    /*
    |--------------------------------------------------
    | Logout
    |--------------------------------------------------
    */

    Route::post('/logout', [
        LoginController::class,
        'logout'
    ])->name('logout');

});
