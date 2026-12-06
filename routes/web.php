<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VisitorLogController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserPrefController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductRatingController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// ── Web Push subscriptions ───────────────────────────────────────────────────
// CSRF-exempt: the SW's pushsubscriptionchange handler runs in a service-worker
// context where no CSRF token is available. The endpoint URL is a 500-char+
// random secret so forgery is not a practical concern.
// Rate-limited to 10 requests/min per IP to prevent table-bloat abuse.
Route::post('/push/subscribe',   [PushSubscriptionController::class, 'store'])
    ->name('push.subscribe')
    ->middleware(['throttle:10,1'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
    ->name('push.unsubscribe')
    ->middleware(['throttle:10,1'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// ── Public ───────────────────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::get('/about-delivery', [PageController::class, 'delivery'])->name('about-delivery');
Route::get('/privacy-terms', [PageController::class, 'privacyTerms'])->name('privacy-terms');

// ── Guest-only (login / register) ────────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Cart ─────────────────────────────────────────────────────────────────────

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::middleware('auth')->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{itemId}', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::get('/cart/data', [CartController::class, 'getData'])->name('cart.data');
    Route::post('/cart/save-for-later/{itemId}', [CartController::class, 'saveForLater'])->name('cart.save-for-later');

    // ── Wishlist ─────────────────────────────────────────────────────────────
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{itemId}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/move-to-cart/{itemId}', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');

    // ── Orders ───────────────────────────────────────────────────────────────
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::post('/order/process', [OrderController::class, 'process'])->name('order.process');
    Route::get('/order/confirmed/{orderNumber}', [OrderController::class, 'confirmed'])->name('order.confirmed');

    // ── Ratings ──────────────────────────────────────────────────────────────
    Route::post('/product/{product}/rate', [ProductRatingController::class, 'store'])->name('product.rate');

    // ── Reviews ───────────────────────────────────────────────────────────────
    Route::post('/product/{product}/review', [ProductReviewController::class, 'store'])->name('product.review.store');

    // ── Notifications ────────────────────────────────────────────────────────
    Route::get('/notifications',             [NotificationController::class, 'index'])   ->name('notifications.index');
    Route::get('/notifications/recent',      [NotificationController::class, 'recent'])  ->name('notifications.recent');
    Route::post('/notifications/read-all',   [NotificationController::class, 'readAll']) ->name('notifications.read-all');
    Route::post('/notifications/{id}/read',  [NotificationController::class, 'markRead'])->name('notifications.read');

    // ── User preferences ─────────────────────────────────────────────────────
    Route::post('/user/price-pref', [UserPrefController::class, 'pricePref'])->name('user.price-pref');
});

// ── Admin ─────────────────────────────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class)
         ->only(['index', 'store', 'edit', 'update', 'destroy'])
         ->names('products');
    Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'deleteImage'])
         ->name('products.delete-image');
    Route::delete('products/{product}/sizes/{size}', [AdminProductController::class, 'deleteSize'])
         ->name('products.delete-size');
    Route::patch('products/{product}/images/{image}/primary', [AdminProductController::class, 'setPrimaryImage'])
         ->name('products.set-primary-image');
    Route::patch('products/{product}/stock', [AdminProductController::class, 'updateStock'])
         ->name('products.update-stock');

    // Orders
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    // Users
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.update-status');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Admin profile
    Route::get('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('profile');
    Route::patch('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Site pages (privacy, terms, about, delivery)
    Route::get('pages', [\App\Http\Controllers\Admin\PageController::class, 'index'])->name('pages.index');
    Route::get('pages/{sitePage}/edit', [\App\Http\Controllers\Admin\PageController::class, 'edit'])->name('pages.edit');
    Route::patch('pages/{sitePage}', [\App\Http\Controllers\Admin\PageController::class, 'update'])->name('pages.update');

    // Product categories
    Route::get('categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::patch('categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    // Promo banners
    Route::resource('promo-banners', \App\Http\Controllers\Admin\PromoBannerController::class)
         ->names('promo-banners');
    Route::patch('promo-banners/{promoBanner}/toggle', [\App\Http\Controllers\Admin\PromoBannerController::class, 'toggleActive'])
         ->name('promo-banners.toggle');

    // Hero banners (top-of-page carousel)
    Route::resource('hero-banners', \App\Http\Controllers\Admin\HeroBannerController::class)
         ->names('hero-banners');
    Route::patch('hero-banners/{heroBanner}/toggle', [\App\Http\Controllers\Admin\HeroBannerController::class, 'toggleActive'])
         ->name('hero-banners.toggle');

    // Product reviews (approve / delete)
    Route::get('reviews', [\App\Http\Controllers\Admin\ProductReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/approve', [\App\Http\Controllers\Admin\ProductReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('reviews/{review}', [\App\Http\Controllers\Admin\ProductReviewController::class, 'destroy'])->name('reviews.destroy');

    // Site settings
    Route::get('settings',  [\App\Http\Controllers\Admin\SettingController::class, 'index']) ->name('settings.index');
    Route::patch('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Visitor logs
    Route::get('visitors',        [VisitorLogController::class, 'index']) ->name('visitors.index');
    Route::get('visitors/export', [VisitorLogController::class, 'export'])->name('visitors.export');
});
