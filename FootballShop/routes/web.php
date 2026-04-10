<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::get('/register', [AdminAuthController::class, 'showRegister'])->name('admin.register');
    Route::post('/register', [AdminAuthController::class, 'register']);

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->names('admin.products');
        
        Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
        Route::put('/orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
        Route::post('/orders/{order}/confirm-payment', [\App\Http\Controllers\Admin\OrderController::class, 'confirmPayment'])->name('admin.orders.confirmPayment');
        
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
    });
});

Route::prefix('petugas')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Petugas\AuthController::class, 'showLogin'])->name('petugas.login');
    Route::post('/login', [\App\Http\Controllers\Petugas\AuthController::class, 'login']);

    Route::get('/register', [\App\Http\Controllers\Petugas\AuthController::class, 'showRegister'])->name('petugas.register');
    Route::post('/register', [\App\Http\Controllers\Petugas\AuthController::class, 'register']);

    Route::post('/logout', [\App\Http\Controllers\Petugas\AuthController::class, 'logout'])->name('petugas.logout');

    Route::middleware('auth:petugas')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Petugas\DashboardController::class, 'index'])->name('petugas.dashboard');
        
        Route::get('/orders', [\App\Http\Controllers\Petugas\OrderController::class, 'index'])->name('petugas.orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Petugas\OrderController::class, 'show'])->name('petugas.orders.show');
        Route::put('/orders/{order}/status', [\App\Http\Controllers\Petugas\OrderController::class, 'updateStatus'])->name('petugas.orders.updateStatus');
        Route::post('/orders/{order}/confirm-payment', [\App\Http\Controllers\Petugas\OrderController::class, 'confirmPayment'])->name('petugas.orders.confirmPayment');
        
        Route::get('/products', [\App\Http\Controllers\Petugas\ProductController::class, 'index'])->name('petugas.products.index');
        Route::put('/products/{product}/stock', [\App\Http\Controllers\Petugas\ProductController::class, 'updateStock'])->name('petugas.products.updateStock');

        Route::get('/reports', [\App\Http\Controllers\Petugas\PaymentReportController::class, 'index'])->name('petugas.reports.index');
        Route::get('/reports/download-pdf', [\App\Http\Controllers\Petugas\PaymentReportController::class, 'downloadPdf'])->name('petugas.reports.downloadPdf');
        Route::get('/reports/{order}/invoice-pdf', [\App\Http\Controllers\Petugas\PaymentReportController::class, 'downloadSinglePdf'])->name('petugas.reports.downloadSinglePdf');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('user.dashboard');
    Route::get('/orders', [\App\Http\Controllers\User\OrderController::class, 'index'])->name('user.orders');
    Route::get('/orders/{order}', [\App\Http\Controllers\User\OrderController::class, 'show'])->name('user.orders.show');
    Route::post('/orders/{order}/upload-payment-proof', [\App\Http\Controllers\User\OrderController::class, 'uploadPaymentProof'])->name('user.orders.uploadPaymentProof');
    Route::post('/orders/{order}/confirm-payment', [\App\Http\Controllers\User\CheckoutController::class, 'confirmPayment'])->name('user.confirmPayment');

    Route::get('/profile', [\App\Http\Controllers\User\ProfileController::class, 'index'])->name('user.profile');
    Route::put('/profile', [\App\Http\Controllers\User\ProfileController::class, 'update'])->name('user.profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\User\ProfileController::class, 'updatePassword'])->name('user.profile.updatePassword');
});

Route::get('/shop', [\App\Http\Controllers\User\ShopController::class, 'index'])->name('shop.index');
Route::post('/cart/add', [\App\Http\Controllers\User\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [\App\Http\Controllers\User\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [\App\Http\Controllers\User\CartController::class, 'update'])->name('cart.update');
Route::get('/cart', [\App\Http\Controllers\User\CartController::class, 'index'])->name('cart.index');
Route::get('/checkout', [\App\Http\Controllers\User\CheckoutController::class, 'index'])->name('checkout.index')->middleware('auth');
Route::post('/checkout', [\App\Http\Controllers\User\CheckoutController::class, 'process'])->name('checkout.process')->middleware('auth');
Route::get('/checkout/payment/{order}', [\App\Http\Controllers\User\CheckoutController::class, 'payment'])->name('checkout.payment')->middleware('auth');
Route::get('/categories', [\App\Http\Controllers\User\CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{type}/{slug}', [\App\Http\Controllers\User\CategoryController::class, 'show'])->name('categories.show');
Route::get('/collections', [\App\Http\Controllers\User\CollectionController::class, 'index'])->name('collections.index');
Route::get('/collections/{slug}', [\App\Http\Controllers\User\CollectionController::class, 'show'])->name('collections.show');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UserAuthController::class, 'loginForm'])->name('login');
Route::post('/login', [UserAuthController::class, 'login']);

Route::get('/register', [UserAuthController::class, 'registerForm']);
Route::post('/register', [UserAuthController::class, 'register']);

Route::post('/logout', [UserAuthController::class, 'logout'])->middleware('auth');

