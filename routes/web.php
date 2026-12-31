<?php

use App\Http\Controllers\Admin\DashboardController;

// Back Office controllers
use App\Http\Controllers\Backoffice\AkawoController;
use App\Http\Controllers\Backoffice\CapitalController;
use App\Http\Controllers\Backoffice\DashboardController as BackofficeDashboardController;
use App\Http\Controllers\Backoffice\ExpenseController;
use App\Http\Controllers\Backoffice\PartnerController;
use App\Http\Controllers\Backoffice\ProductController as BackofficeProductController;
use App\Http\Controllers\Backoffice\PurchaseController;
use App\Http\Controllers\Backoffice\ReportController;
use App\Http\Controllers\Backoffice\RentController;
use App\Http\Controllers\Backoffice\SaleController;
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

// ── Back Office ────────────────────────────────────────────────────────────
Route::prefix('backoffice')->name('backoffice.')->middleware(['auth', 'backoffice'])->group(function () {

    // Dashboard
    Route::get('/', [BackofficeDashboardController::class, 'index'])->name('dashboard');

    // Products & Stock (write actions admin-only, enforced in controller)
    Route::get('products',           [BackofficeProductController::class, 'index'])  ->name('products.index');
    Route::get('products/create',    [BackofficeProductController::class, 'create']) ->name('products.create');
    Route::post('products',          [BackofficeProductController::class, 'store'])  ->name('products.store');
    Route::get('products/{product}/edit', [BackofficeProductController::class, 'edit'])  ->name('products.edit');
    Route::put('products/{product}',      [BackofficeProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}',   [BackofficeProductController::class, 'destroy'])->name('products.destroy');

    // Restocks / Purchases (admin-only, enforced in controller)
    Route::get('purchases',        [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('purchases',       [PurchaseController::class, 'store'])->name('purchases.store');

    // Sales
    Route::get('sales',             [SaleController::class, 'index']) ->name('sales.index');
    Route::get('sales/create',      [SaleController::class, 'create'])->name('sales.create');
    Route::post('sales',            [SaleController::class, 'store']) ->name('sales.store');
    Route::get('sales/{sale}',      [SaleController::class, 'show'])  ->name('sales.show');

    // Expenses
    Route::get('expenses',           [ExpenseController::class, 'index'])  ->name('expenses.index');
    Route::get('expenses/create',    [ExpenseController::class, 'create']) ->name('expenses.create');
    Route::post('expenses',          [ExpenseController::class, 'store'])  ->name('expenses.store');

    // Expense categories (admin-only, enforced in controller) — registered before {expense} wildcard
    Route::post('expenses/categories',              [ExpenseController::class, 'storeCategory'])  ->name('expenses.categories.store');
    Route::delete('expenses/categories/{category}', [ExpenseController::class, 'destroyCategory'])->name('expenses.categories.destroy');

    // Wildcard expense routes — must come after all static /expenses/* registrations
    Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Rent Tracker
    Route::get('rent',                            [RentController::class, 'index'])          ->name('rent.index');
    Route::post('rent/configure',                 [RentController::class, 'configure'])      ->name('rent.configure');
    Route::post('rent/payments',                  [RentController::class, 'storePayment'])   ->name('rent.payment.store');
    Route::delete('rent/payments/{payment}',      [RentController::class, 'destroyPayment'])->name('rent.payment.destroy');

    // Akawo
    Route::get('akawo',                                              [AkawoController::class, 'index'])             ->name('akawo.index');
    Route::post('akawo',                                             [AkawoController::class, 'store'])             ->name('akawo.store');
    Route::delete('akawo/{entry}',                                   [AkawoController::class, 'destroy'])           ->name('akawo.destroy');
    Route::post('akawo/institutions',                                [AkawoController::class, 'storeInstitution'])  ->name('akawo.institutions.store');
    Route::patch('akawo/institutions/{institution}',                 [AkawoController::class, 'updateInstitution'])->name('akawo.institutions.update');
    Route::patch('akawo/institutions/{institution}/toggle',          [AkawoController::class, 'toggleInstitution'])->name('akawo.institutions.toggle');

    // Partners (admin-only controller)
    Route::get('partners',                           [PartnerController::class, 'index'])            ->name('partners.index');
    Route::post('partners',                          [PartnerController::class, 'store'])            ->name('partners.store');
    Route::patch('partners/{partner}/permissions',   [PartnerController::class, 'updatePermissions'])->name('partners.permissions');
    Route::delete('partners/{partner}',              [PartnerController::class, 'revoke'])           ->name('partners.revoke');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Capital & Investments
    Route::get('capital',              [CapitalController::class, 'index'])  ->name('capital.index');
    Route::post('capital',             [CapitalController::class, 'store'])  ->name('capital.store');
    Route::delete('capital/{entry}',   [CapitalController::class, 'destroy'])->name('capital.destroy');
});
