<?php

use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CommissionController as AdminCommissionController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiteshipWebhookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommissionAssetController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Storefront routes
Route::middleware('throttle:web')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/commission', [CommissionController::class, 'index'])->name('commission.index');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->middleware('throttle:web')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');
    Route::get('/register', [AuthController::class, 'showRegister'])->middleware('throttle:web')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::middleware(['auth', 'throttle:web'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'addItem'])->middleware('throttle:cart')->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'updateItem'])
        ->whereNumber('cartItem')
        ->middleware('throttle:cart')
        ->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'removeItem'])
        ->whereNumber('cartItem')
        ->middleware('throttle:cart')
        ->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/checkout/areas', [CheckoutController::class, 'searchAreas'])
        ->middleware('throttle:external-api')
        ->name('checkout.areas');
    Route::post('/checkout/shipping-rates', [CheckoutController::class, 'rates'])
        ->middleware('throttle:external-api')
        ->name('checkout.rates');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->middleware('throttle:checkout')
        ->name('checkout.store');

    // Orders and tracking
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/lookup/{orderNumber}', [OrderController::class, 'lookup'])
        ->middleware('throttle:order-lookup')
        ->name('orders.lookup');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::get('/orders/{order}/track', [OrderController::class, 'track'])
        ->whereNumber('order')
        ->name('orders.track');
    Route::post('/orders/{order}/check-payment', [OrderController::class, 'checkPayment'])
        ->whereNumber('order')
        ->middleware('throttle:external-api')
        ->name('orders.check-payment');
    Route::post('/orders/{order}/refresh-tracking', [OrderController::class, 'refreshTracking'])
        ->whereNumber('order')
        ->middleware('throttle:external-api')
        ->name('orders.refresh-tracking');

    // Commission
    Route::post('/commission', [CommissionController::class, 'store'])
        ->middleware('throttle:uploads')
        ->name('commission.store');
    Route::patch('/commission/{commission}/cancel', [CommissionController::class, 'cancel'])
        ->whereNumber('commission')
        ->middleware('throttle:mutations')
        ->name('commission.cancel');
    Route::post('/commission/{commission}/revision', [CommissionController::class, 'requestRevision'])
        ->whereNumber('commission')
        ->middleware('throttle:mutations')
        ->name('commission.revision');
    Route::get('/commissions/{commission}/assets/{kind}/{index}', [CommissionAssetController::class, 'show'])
        ->whereNumber('commission')
        ->whereIn('kind', ['reference', 'result'])
        ->whereNumber('index')
        ->name('commissions.assets.show');

    // Customer profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->middleware('throttle:mutations')
        ->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:sensitive')
        ->name('profile.password');
});

// Webhook CSRF exceptions are registered in bootstrap/app.php.
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->middleware('throttle:webhooks')
    ->name('midtrans.webhook');
Route::post('/biteship/webhook', [BiteshipWebhookController::class, 'handle'])
    ->middleware('throttle:webhooks')
    ->name('biteship.webhook');

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin', 'throttle:web'])->name('admin.')->group(function () {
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
    Route::post('/shipping/{shipment}/book-biteship', [AdminShipmentController::class, 'bookWithBiteship'])
        ->middleware('throttle:external-api')
        ->name('shipping.book-biteship');
    Route::post('/shipping/{shipment}/sync-biteship', [AdminShipmentController::class, 'syncTracking'])
        ->middleware('throttle:external-api')
        ->name('shipping.sync-biteship');

    // Customers
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::put('/customers/{customer}', [AdminCustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

    // Promotions
    Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions.index');
    Route::post('/promotions', [AdminPromotionController::class, 'store'])->name('promotions.store');
    Route::put('/promotions/{promotion}', [AdminPromotionController::class, 'update'])->name('promotions.update');
    Route::delete('/promotions/{promotion}', [AdminPromotionController::class, 'destroy'])
        ->name('promotions.destroy');

    // Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Inventory
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::patch('/inventory/{product}/adjust', [AdminInventoryController::class, 'adjustStock'])
        ->name('inventory.adjust');

    // Notifications
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/read', [AdminNotificationController::class, 'markAllRead'])->name('notifications.read');

    // Analytics
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/export-pdf', [AdminAnalyticsController::class, 'exportPdf'])
        ->middleware('throttle:pdf-export')
        ->name('analytics.export-pdf');

    // Commissions
    Route::get('/commissions', [AdminCommissionController::class, 'index'])->name('commissions.index');
    Route::put('/commissions/{commission}', [AdminCommissionController::class, 'update'])
        ->name('commissions.update');
    Route::delete('/commissions/{commission}', [AdminCommissionController::class, 'destroy'])
        ->name('commissions.destroy');
});
