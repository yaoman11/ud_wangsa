<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\PublicOrderController;
use App\Http\Controllers\DeliveryNoteController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/auth', function () {
    return view('auth.auth');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

#make routes for admin dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'showAdminDashboard'])->name('dashboard');
});

#make routes for admin customers
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('customers', CustomerController::class, ['as' => 'admin']);
});

#make routes for admin products
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('products', ProductsController::class, ['as' => 'admin']);
});

#make routes for admin productions
Route::prefix('admin/productions')->name('admin.productions.')->group(function () {
    Route::get('/', [ProductionController::class, 'index'])->name('index');
    Route::get('/product/{id}', [ProductionController::class, 'productProductions'])->name('product');
    Route::get('/create', [ProductionController::class, 'create'])->name('create');
    Route::post('/', [ProductionController::class, 'store'])->name('store');
    Route::delete('/{id}', [ProductionController::class, 'destroy'])->name('destroy');
});

#make routes for admin orders (primary key is invoice_number)
Route::prefix('admin/orders')->name('admin.orders.')->middleware('auth')->group(function () {
    Route::get('/', [OrdersController::class, 'index'])->name('index');
    Route::get('/create', [OrdersController::class, 'create'])->name('create');
    Route::post('/', [OrdersController::class, 'store'])->name('store');
    Route::get('/{invoice_number}', [OrdersController::class, 'show'])->name('show');
    Route::get('/{invoice_number}/edit', [OrdersController::class, 'edit'])->name('edit');
    Route::put('/{invoice_number}', [OrdersController::class, 'update'])->name('update');
    Route::delete('/{invoice_number}', [OrdersController::class, 'destroy'])->name('destroy');
    Route::get('/{invoice_number}', [OrdersController::class, 'show'])->name('show');
});


#make routes for trasnferred orders
Route::prefix('admin/transferred_orders')->name('admin.transferred_orders.')->middleware('auth')->group(function () {
    Route::get('/', [OrdersController::class, 'transferred'])->name('index');
    Route::get('/{invoice_number}/edit', [OrdersController::class, 'editTransferred'])->name('edit');
    Route::put('/{invoice_number}', [OrdersController::class, 'updateTransferred'])->name('update');
    Route::delete('/{invoice_number}', [OrdersController::class, 'deleteTransferred'])->name('delete');
});
Route::prefix('/admin/public_orders')->name('admin.public_orders.')->group(function () {
    Route::get('/', [PublicOrderController::class, 'index'])->middleware('auth')->name('index');
    Route::get('/{publicOrder}', [PublicOrderController::class, 'show'])->middleware('auth')->name('show');
    Route::post('/', [PublicOrderController::class, 'store'])->middleware('auth')->name('store');
    Route::put('/{publicOrder}', [PublicOrderController::class, 'update'])->middleware('auth')->name('update');
    Route::delete('/{publicOrder}', [PublicOrderController::class, 'destroy'])->middleware('auth')->name('destroy');
});

#make routes for public user orders
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [PublicOrderController::class, 'index'])->name('index');
    Route::get('/create', [PublicOrderController::class, 'create'])->name('create');
    Route::post('/', [PublicOrderController::class, 'store'])->name('store');
});

#make routes for delivery notes as 'admin'
Route::prefix('admin/delivery_notes')->name('admin.delivery_notes.')->middleware('auth')->group(function () {
    Route::get('/', [DeliveryNoteController::class, 'index'])->name('index');
    Route::get('/create', [DeliveryNoteController::class, 'create'])->name('create');
    Route::post('/', [DeliveryNoteController::class, 'store'])->name('store');
    Route::get('/{note}', [DeliveryNoteController::class, 'show'])->name('show');
    Route::get('/{note}/edit', [DeliveryNoteController::class, 'edit'])->name('edit');
    Route::put('/{note}', [DeliveryNoteController::class, 'update'])->name('update');
    Route::delete('/{note}', [DeliveryNoteController::class, 'destroy'])->name('destroy');
});

Route::delete('admin/delivery_notes/{note}/orders/{invoice}', [DeliveryNoteController::class, 'detachOrder'])
    ->name('admin.delivery_notes.detachOrder')->middleware('auth');

Route::get('admin/delivery_notes/{note}/orders/{invoice}/proof', [DeliveryNoteController::class, 'proofForm'])
    ->name('admin.delivery_notes.proof')->middleware('auth');

Route::post('admin/delivery_notes/{note}/orders/{invoice}/proof', [DeliveryNoteController::class, 'uploadProof'])
    ->name('admin.delivery_notes.uploadProof')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('admin/stock_logs', [StockLogController::class, 'index'])
        ->name('admin.stock_reports.index');
    Route::get('/admin/stock_logs/pdf', [StockLogController::class, 'exportPDF'])
        ->name('admin.stock_reports.pdf');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/reports/sales', [ReportController::class, 'salesReport'])
        ->name('admin.reports.sales');
    Route::get('/admin/reports/sales/pdf', [ReportController::class, 'exportSalesPDF'])
        ->name('admin.reports.sales.pdf');
});

// Public page (boleh diakses semua orang)
Route::get('/', [PublicOrderController::class, 'home'])->name('public.home');
Route::get('/order-request', [PublicOrderController::class, 'create'])->name('public.order');
Route::post('/order-request', [PublicOrderController::class, 'store'])->name('public.order.store');