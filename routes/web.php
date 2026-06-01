<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminOrderController;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;

// Home Route
Route::get('/', function () {
    $categories = Category::all();
    $products = Product::with('category')->take(4)->get();

    return view('welcome', compact('categories', 'products'));
})->name('home');


Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Catalog routes
Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogue/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->middleware(['auth', 'verified'])->name('cart.checkout');

// Payment Protected Group
Route::middleware(['auth', 'verified'])->prefix('payment')->name('payment.')->group(function () {
    Route::get('/demo/{order}', [PaymentController::class, 'demo'])->name('demo');
    Route::post('/demo/{order}/confirm', [PaymentController::class, 'confirmDemo'])->name('demo.confirm');
    Route::post('/demo/{order}/cancel', [PaymentController::class, 'cancelDemo'])->name('demo.cancel');
    Route::get('/stripe/success', [PaymentController::class, 'stripeSuccess'])->name('stripe.success');
    Route::get('/stripe/cancel/{order}', [PaymentController::class, 'stripeCancel'])->name('stripe.cancel');
});

// Stripe Webhook (Unprotected from auth)
Route::post('/payment/webhook', [PaymentController::class, 'stripeWebhook'])->name('payment.webhook');

// Advisor routes
Route::get('/advisor', [AdvisorController::class, 'index'])->name('advisor.index');
Route::post('/advisor', [AdvisorController::class, 'recommend'])->name('advisor.recommend');

// Language Switcher
Route::get('/lang/{lang}', [LanguageController::class, 'switchLang'])->name('lang.switch');

// User Dashboard
Route::get('/dashboard', function () {
    $orders = Order::where('user_id', auth()->id())->with('items.product')->latest()->get();
    return view('dashboard', compact('orders'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/orders', function () {
    return redirect()->route('dashboard');
})->middleware(['auth', 'verified'])->name('orders.index');

// Auth Profile management
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Dashboard & Resources
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Explicitly using string format here prevents class collision with your front-end DashboardController import
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Resource routes mapped directly to ensure clean namespace target targeting
    Route::resource('products', \App\Http\Controllers\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    
    // Admin Management Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

require __DIR__.'/auth.php';