<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Products / Inventory
    Route::get('/inventory', [ProductController::class, 'index'])->name('inventory.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('inventory.create');
    Route::post('/products', [ProductController::class, 'store'])->name('inventory.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('inventory.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('inventory.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('inventory.destroy');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Customers
    Route::resource('customers', CustomerController::class)->only(['index', 'create', 'store']);

    // Banners
    Route::resource('banners', BannerController::class);

    // Coupons
    Route::resource('coupons', CouponController::class);

    // Orders / Order Management
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'downloadInvoice'])->name('orders.invoice');

    // Invoices
    Route::resource('invoices', InvoiceController::class)->only(['index', 'show', 'store']);

    // Reports & Docs
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/docs', [DocsController::class, 'index'])->name('docs.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
