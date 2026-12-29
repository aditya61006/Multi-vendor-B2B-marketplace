<?php
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SellerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Seller\EnquiryController as SellerEnquiryController;
use App\Http\Controllers\Buyer\EnquiryController as BuyerEnquiryController;
use App\Http\Controllers\Buyer\FavouriteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Buyer\ProductController as BuyerProductController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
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

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware('role:admin');

    Route::get('/seller/dashboard', [DashboardController::class, 'index'])->middleware('role:seller');

    Route::get('/buyer/dashboard', [DashboardController::class, 'index'])->middleware('role:buyer');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        
        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');

        Route::get('/sellers', [SellerController::class, 'index'])->name('sellers.index');

        Route::patch('/sellers/{company}/status', [SellerController::class, 'updateStatus'])->name('sellers.updateStatus');

        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');

        Route::patch('/products/{product}/status', [AdminProductController::class, 'updateStatus'])->name('products.updateStatus');

        Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');

        Route::patch('/enquiries/{enquiry}/status', [AdminEnquiryController::class, 'updateStatus'])->name('enquiries.updateStatus');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        
        Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.updateStatus');
    });

    Route::middleware('role:seller')->prefix('seller')->name('seller.')->group(function () {

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');
            
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

        Route::get('/enquiries', [SellerController::class, 'index'])
            ->name('enquiries.index');

        Route::post('/enquiries/{enquiry}/respond', [SellerEnquiryController::class, 'respond'])
            ->name('enquiries.respond');
    });

    Route::middleware('role:buyer')->prefix('buyer')->name('buyer.')->group(function () {
        
        Route::get('/products', [BuyerProductController::class, 'index'])->name('products.index');

        Route::get('/products/{product}', [BuyerProductController::class, 'show'])->name('products.show');

        Route::post('/products/{product}/enquiry', [BuyerEnquiryController::class, 'store'])->name('products.enquiry');

        Route::get('/enquiries', [BuyerEnquiryController::class, 'index'])->name('enquiries.index');

        Route::post('/products/{product}/favourite', [FavouriteController::class, 'store'])->name('favourites.store');

        Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');

        Route::delete('/favourites/{favourite}', [FavouriteController::class, 'destroy'])->name('favourites.destroy');
    });
});