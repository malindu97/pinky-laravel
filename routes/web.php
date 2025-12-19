<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Business\BusinessController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [HomeController::class, 'products'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('products.show');

// Static Pages Routes
Route::get('/company-info', [PageController::class, 'companyInfo'])->name('pages.company-info');
Route::get('/help-support', [PageController::class, 'helpSupport'])->name('pages.help-support');
Route::get('/customer-care', [PageController::class, 'customerCare'])->name('pages.customer-care');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('pages.privacy-policy');
Route::get('/terms-conditions', [PageController::class, 'termsConditions'])->name('pages.terms-conditions');

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{productId}', [CartController::class, 'add'])->name('add');
    Route::delete('/remove/{productId}', [CartController::class, 'remove'])->name('remove');
    Route::put('/update/{productId}', [CartController::class, 'update'])->name('update');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
});

// Order Routes
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/store', [OrderController::class, 'store'])->name('store');
    Route::get('/success/{orderId}', [OrderController::class, 'success'])->name('success');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');
    
    // Stripe Payment Routes
    Route::get('/stripe/checkout/{orderId}', [OrderController::class, 'stripeCheckout'])->name('stripe.checkout');
    Route::get('/stripe/success/{orderId}', [OrderController::class, 'stripeSuccess'])->name('stripe.success');
    Route::get('/stripe/cancel/{orderId}', [OrderController::class, 'stripeCancel'])->name('stripe.cancel');
    Route::post('/stripe/webhook', [OrderController::class, 'stripeWebhook'])->name('stripe.webhook');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Profile Routes (requires user session)
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Products
    Route::get('/products', [AdminController::class, 'viewProducts'])->name('products.index');
    Route::get('/products/pending', [AdminController::class, 'pendingProducts'])->name('products.pending');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{id}/approve', [AdminController::class, 'approveProduct'])->name('products.approve');
    Route::post('/products/{id}/reject', [AdminController::class, 'rejectProduct'])->name('products.reject');
    
    // Categories
    Route::get('/categories', [AdminController::class, 'viewCategories'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // Brands
    Route::get('/brands', [AdminController::class, 'viewBrands'])->name('brands.index');
    Route::get('/brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('/brands', [BrandController::class, 'store'])->name('brands.store');
    Route::get('/brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('/brands/{id}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
    
    // Users
    Route::get('/users', [AdminController::class, 'viewUsers'])->name('users.index');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.destroy');
    
    // Businesses
    Route::get('/businesses', [AdminController::class, 'viewBusinesses'])->name('businesses.index');
    Route::post('/businesses/{id}/approve', [AdminController::class, 'approveBusiness'])->name('businesses.approve');
    Route::post('/businesses/{id}/reject', [AdminController::class, 'rejectBusiness'])->name('businesses.reject');
    Route::delete('/businesses/{id}', [AdminController::class, 'deleteBusiness'])->name('businesses.destroy');
    
    // Orders
    Route::get('/orders', [AdminController::class, 'viewOrders'])->name('orders.index');
    Route::get('/orders/{id}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::put('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
});

// Business Routes
Route::prefix('business')->name('business.')->middleware(['business'])->group(function () {
    Route::get('/dashboard', [BusinessController::class, 'dashboard'])->name('dashboard');
    
    // Products
    Route::get('/products', [BusinessController::class, 'viewProducts'])->name('products.index');
    Route::get('/products/create', [BusinessController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [BusinessController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}/edit', [BusinessController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [BusinessController::class, 'updateProduct'])->name('products.update');
    
    // Orders
    Route::get('/orders', [BusinessController::class, 'myOrders'])->name('orders.index');
    
    // Reports
    Route::get('/reports', [BusinessController::class, 'reports'])->name('reports.index');
});

