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
use App\Http\Controllers\Buyer\ProfileController;
use App\Http\Controllers\Seller\CompanyController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

// Homepage
use App\Models\Category;
use App\Models\Product;

Route::get('/', function (Request $request) {
    $categories = Category::where('is_active', true)
        ->whereNull('parent_id')
        ->get();

    $productsQuery = Product::with(['company', 'images', 'category'])
        ->where('status', 'active')
        ->where('is_available', true)
        ->whereHas('company', function ($query) {
            $query->where('approval_status', 'approved');
        });

    if ($request->filled('search')) {
        $search = $request->search;

        $productsQuery->where(function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhereHas('category', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('company', function ($q) use ($search) {
                    $q->where('company_name', 'like', '%' . $search . '%');
                });
        });
    }

    $products = $productsQuery->latest()->take(8)->get();

    return view('home', compact('categories', 'products'));
});

// Guest routes
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Buyer registration
    Route::get('/register/buyer', [RegistrationController::class, 'showBuyerRegistration'])->name('register.buyer');

    Route::post('/register/buyer', [RegistrationController::class, 'registerBuyer']);

    // Seller registration
    Route::get('/register/seller', [RegistrationController::class, 'showSellerRegistration'])->name('register.seller');

    Route::post('/register/seller', [RegistrationController::class, 'registerSeller']);

    Route::get('/forgot-password', function () {
        return view('auth.forget-password'); })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    })->name('password.email');

        Route::get('/reset-password/{token}', function (Request $request, string $token) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->email,
    ]);
        })->name('password.reset');

    Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
    })->name('password.update');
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

        Route::get('/company/profile', [CompanyController::class, 'edit'])
            ->name('company.edit');

        Route::put('/company/profile', [CompanyController::class, 'update'])
            ->name('company.update');
    });

    Route::middleware('role:buyer')->prefix('buyer')->name('buyer.')->group(function () {
        
        Route::get('/products', [BuyerProductController::class, 'index'])->name('products.index');

        Route::get('/products/{product}', [BuyerProductController::class, 'show'])->name('products.show');

        Route::post('/products/{product}/enquiry', [BuyerEnquiryController::class, 'store'])->name('products.enquiry');

        Route::get('/enquiries', [BuyerEnquiryController::class, 'index'])->name('enquiries.index');

        Route::post('/products/{product}/favourite', [FavouriteController::class, 'store'])->name('favourites.store');

        Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');

        Route::delete('/favourites/{favourite}', [FavouriteController::class, 'destroy'])->name('favourites.destroy');
            
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});
