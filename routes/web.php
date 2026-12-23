<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SellerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Seller\ProductController;

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Buyer registration
    Route::get('/register/buyer', [RegistrationController::class, 'showBuyerRegistration'])->name('register.buyer');

    Route::post('/register/buyer', [RegistrationController::class, 'registerBuyer']);

    // Seller registration
    Route::get('/register/seller', [RegistrationController::class, 'showSellerRegistration'])->name('register.seller');

    Route::post('/register/seller', [RegistrationController::class, 'registerSeller']);
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin');

    Route::get('/seller/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:seller');

    Route::get('/buyer/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:buyer');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');



    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');



        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])
            ->name('categories.toggle');


        Route::get('/sellers', [SellerController::class, 'index'])
            ->name('sellers.index');

        Route::patch('/sellers/{company}/status', [SellerController::class, 'updateStatus'])
            ->name('sellers.updateStatus');
        
       
    });



    Route::middleware('role:seller')->prefix('seller')->name('seller.')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');
    });
});