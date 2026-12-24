<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\BiteshipWebhookController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CommissionController as AdminCommissionController;

/*
|--------------------------------------------------------------------------
| Customer Storefront Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/commission', [CommissionController::class, 'index'])->name('commission.index');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'addItem'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'updateItem'])->whereNumber('cartItem')->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'removeItem'])->whereNumber('cartItem')->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/checkout/areas', [CheckoutController::class, 'searchAreas'])->name('checkout.areas');
    Route::post('/checkout/shipping-rates', [CheckoutController::class, 'rates'])->name('checkout.rates');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Orders (Authenticated + Ownership-Scoped Quick Tracking Lookup)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/lookup/{orderNumber}', [OrderController::class, 'lookup'])
        ->middleware('throttle:20,1')
        ->name('orders.lookup');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::get('/orders/{order}/track', [OrderController::class, 'track'])->whereNumber('order')->name('orders.track');
    Route::post('/orders/{order}/check-payment', [OrderController::class, 'checkPayment'])->whereNumber('order')->name('orders.check-payment');
    Route::post('/orders/{order}/refresh-tracking', [OrderController::class, 'refreshTracking'])->whereNumber('order')->name('orders.refresh-tracking');

    // Commission
    Route::post('/commission', [CommissionController::class, 'store'])->name('commission.store');
    Route::patch('/commission/{commission}/cancel', [CommissionController::class, 'cancel'])->whereNumber('commission')->name('commission.cancel');
    Route::post('/commission/{commission}/revision', [CommissionController::class, 'requestRevision'])->whereNumber('commission')->name('commission.revision');

    // Customer Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Midtrans & Biteship Webhooks (CSRF-exempt in bootstrap/app.php)
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');
Route::post('/biteship/webhook', [BiteshipWebhookController::class, 'handle'])->name('biteship.webhook');

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Payments
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');

    // Shipping
    Route::get('/shipping', [AdminShipmentController::class, 'index'])->name('shipping.index');
    Route::post('/shipping', [AdminShipmentController::class, 'store'])->name('shipping.store');
    Route::patch('/shipping/{shipment}', [AdminShipmentController::class, 'update'])->name('shipping.update');
    Route::post('/shipping/{shipment}/book-biteship', [AdminShipmentController::class, 'bookWithBiteship'])->name('shipping.book-biteship');
    Route::post('/shipping/{shipment}/sync-biteship', [AdminShipmentController::class, 'syncTracking'])->name('shipping.sync-biteship');

    // Customers
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::put('/customers/{customer}', [AdminCustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

    // Promotions
    Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions.index');
    Route::post('/promotions', [AdminPromotionController::class, 'store'])->name('promotions.store');
    Route::put('/promotions/{promotion}', [AdminPromotionController::class, 'update'])->name('promotions.update');
    Route::delete('/promotions/{promotion}', [AdminPromotionController::class, 'destroy'])->name('promotions.destroy');

    // Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Inventory
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::patch('/inventory/{product}/adjust', [AdminInventoryController::class, 'adjustStock'])->name('inventory.adjust');

    // Notifications
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');

    // Analytics
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/export-pdf', [AdminAnalyticsController::class, 'exportPdf'])->name('analytics.export-pdf');

    // Commissions
    Route::get('/commissions', [AdminCommissionController::class, 'index'])->name('commissions.index');
    Route::put('/commissions/{commission}', [AdminCommissionController::class, 'update'])->name('commissions.update');
    Route::delete('/commissions/{commission}', [AdminCommissionController::class, 'destroy'])->name('commissions.destroy');
});
