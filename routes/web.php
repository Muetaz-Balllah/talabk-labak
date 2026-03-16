<?php

use App\Http\Controllers\Admin\AdController as AdminAdController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\DeliveryCityController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\RegisterController as AdminRegisterController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Store\DashboardController as StoreDashboard;
use App\Http\Controllers\Store\OrderController as StoreOrderController;
use App\Http\Controllers\Store\ProductController as StoreProductController;
use App\Http\Controllers\Driver\AuthController as DriverAuthController;
use App\Http\Controllers\Driver\DashboardController as DriverDashboardController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use Illuminate\Support\Facades\Route;

// الواجهة العامة
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore');

// لوحة المتجر (يجب أن تكون قبل /store/{store} حتى لا يُلتقط /store/products كمتجر)
Route::prefix('store')->name('store.')->middleware(['auth', 'store.owner'])->group(function () {
    Route::get('/', [StoreDashboard::class, 'index'])->name('dashboard');
    Route::get('notifications/orders-count', [StoreOrderController::class, 'ordersCount'])->name('notifications.orders-count');
    Route::put('profile', [StoreDashboard::class, 'updateProfile'])->name('profile.update');
    Route::resource('products', StoreProductController::class)->except('show');
    Route::get('orders', [StoreOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [StoreOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/status', [StoreOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

Route::get('/store/{store}', [\App\Http\Controllers\StoreController::class, 'show'])->name('store.show');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

// حسابي — صفحة موحدة لتسجيل الدخول وإنشاء الحساب (زبون / متجر / سائق)
Route::get('/my', [\App\Http\Controllers\MyAccountController::class, 'show'])->name('my');
Route::get('/my/pending', [\App\Http\Controllers\MyAccountController::class, 'pending'])->name('my.pending')->middleware('auth');
Route::post('/my/login', [\App\Http\Controllers\MyAccountController::class, 'login'])->name('my.login');
Route::post('/my/register', [\App\Http\Controllers\MyAccountController::class, 'register'])->name('my.register');
Route::post('/my/logout', [\App\Http\Controllers\MyAccountController::class, 'logout'])->name('my.logout');

// توجيه الروابط القديمة إلى صفحة حسابي
Route::get('/login', fn () => redirect()->route('my'))->name('login');
Route::get('/register', fn () => redirect()->route('my'));
Route::get('/stores/login', fn () => redirect()->route('my'));
Route::get('/stores/register', fn () => redirect()->route('my'));
Route::get('/driver/login', fn () => redirect()->route('my'));
Route::get('/driver/register', fn () => redirect()->route('my'));
Route::get('/customer/login', fn () => redirect()->route('my'));
Route::get('/customer/register', fn () => redirect()->route('my'));

// السلة وإتمام الطلب — تعمل للضيف (بدون حساب) وللمستخدم المسجّل
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.updateQuantity');
Route::post('/cart/remove-item', [CartController::class, 'removeItem'])->name('cart.removeItem');
Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update')->middleware('auth');
Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy')->middleware('auth');
Route::post('/cart/{cartItem}/remove', [CartController::class, 'destroy'])->name('cart.remove')->middleware('auth');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// حسابي وطلباتي (للمستخدم المسجّل فقط)
Route::middleware('auth')->group(function () {
    Route::get('/account', [\App\Http\Controllers\AccountController::class, 'index'])->name('account');
    Route::put('/account', [\App\Http\Controllers\AccountController::class, 'updateProfile'])->name('account.update');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// السائقون — تسجيل دخول وإنشاء حساب ولوحة التحكم
Route::prefix('driver')->name('driver.')->group(function () {
    Route::get('login', [DriverAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [DriverAuthController::class, 'login']);
    Route::get('register', [DriverAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [DriverAuthController::class, 'register']);
    Route::post('logout', [DriverAuthController::class, 'logout'])->name('logout');
    Route::get('/', [DriverDashboardController::class, 'index'])->name('dashboard')->middleware('driver.auth');
    Route::get('notifications/orders-count', [DriverDashboardController::class, 'ordersCount'])->name('notifications.orders-count')->middleware('driver.auth');
    Route::post('toggle-availability', [DriverDashboardController::class, 'toggleAvailability'])->name('toggle-availability')->middleware('driver.auth');
    Route::post('orders/{order}/status', [\App\Http\Controllers\Driver\OrderController::class, 'updateStatus'])->name('orders.update-status')->middleware('driver.auth');
});

// الزبون — تسجيل دخول وإنشاء حساب ولوحة تحكم منفصلة (مثل السائقين)
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [CustomerAuthController::class, 'login']);
    Route::get('register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [CustomerAuthController::class, 'register']);
    Route::post('logout', [CustomerAuthController::class, 'logout'])->name('logout');
    Route::middleware('customer')->group(function () {
        Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [CustomerProfileController::class, 'index'])->name('profile.index');
        Route::put('profile', [CustomerProfileController::class, 'update'])->name('profile.update');
        Route::get('orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    });
});

// لوحة الإدارة — تسجيل دخول منفصل (للمسؤولين فقط)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login']);
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('logout')->middleware('auth:admin');
});

// لوحة الإدارة — مسؤولو النظام فقط (تسجيل الدخول من /admin/login — guard منفصل عن الموقع)
Route::prefix('admin')->name('admin.')->middleware(['admin.access'])->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('stores', [AdminStoreController::class, 'index'])->name('stores.index');
    Route::get('stores/{store}', [AdminStoreController::class, 'show'])->name('stores.show');
    Route::post('stores/{store}/approve', [AdminStoreController::class, 'approve'])->name('stores.approve');
    Route::post('stores/{store}/reject', [AdminStoreController::class, 'reject'])->name('stores.reject');
    Route::post('stores/{store}/suspend', [AdminStoreController::class, 'suspend'])->name('stores.suspend');
    Route::post('stores/{store}/reactivate', [AdminStoreController::class, 'reactivate'])->name('stores.reactivate');
    Route::delete('stores/{store}', [AdminStoreController::class, 'destroy'])->name('stores.destroy');
    Route::post('products/{product}/approve', [AdminProductController::class, 'approve'])->name('products.approve');
    Route::post('products/{product}/reject', [AdminProductController::class, 'reject'])->name('products.reject');
    Route::post('products/{product}/deactivate', [AdminProductController::class, 'deactivate'])->name('products.deactivate');
    Route::post('products/{product}/activate', [AdminProductController::class, 'activate'])->name('products.activate');
    Route::delete('products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::get('drivers', [AdminDriverController::class, 'index'])->name('drivers.index');
    Route::get('drivers/{driver}', [AdminDriverController::class, 'show'])->name('drivers.show');
    Route::post('drivers/{driver}/approve', [AdminDriverController::class, 'approve'])->name('drivers.approve');
    Route::post('drivers/{driver}/reject', [AdminDriverController::class, 'reject'])->name('drivers.reject');
    Route::post('drivers/{driver}/suspend', [AdminDriverController::class, 'suspend'])->name('drivers.suspend');
    Route::post('drivers/{driver}/reactivate', [AdminDriverController::class, 'reactivate'])->name('drivers.reactivate');
    Route::delete('drivers/{driver}', [AdminDriverController::class, 'destroy'])->name('drivers.destroy');
    Route::post('drivers/{driver}/add-balance', [AdminDriverController::class, 'addBalance'])->name('drivers.add-balance');
    Route::post('drivers/{driver}/deduct-balance', [AdminDriverController::class, 'deductBalance'])->name('drivers.deduct-balance');
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('orders/assign-driver', [AdminOrderController::class, 'assignDriver'])->name('orders.assign-driver');

    // المسؤول الكامل فقط: المستخدمون، الإعدادات، مدن التوصيل، الفئات، تسجيل الحسابات
    Route::middleware('super.admin')->group(function () {
        Route::get('register', [AdminRegisterController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [AdminRegisterController::class, 'register']);
        Route::resource('users', UserController::class);
        Route::post('users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
        Route::post('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('delivery-cities', [DeliveryCityController::class, 'store'])->name('delivery-cities.store');
        Route::put('delivery-cities/{deliveryCity}', [DeliveryCityController::class, 'update'])->name('delivery-cities.update');
        Route::delete('delivery-cities/{deliveryCity}', [DeliveryCityController::class, 'destroy'])->name('delivery-cities.destroy');
        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('categories/{category}/icon', [AdminCategoryController::class, 'updateIcon'])->name('categories.update-icon');
        Route::resource('ads', AdminAdController::class)->except('show');
    });
});

/*
| احتياطي للاستضافة المشتركة: إن لم يعمل storage:link (الرابط الرمزي)،
| نخدم الملفات من storage/app/public عبر هذا المسار حتى تظهر الصور.
*/
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!\Illuminate\Support\Facades\File::isFile($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('storage.fallback');
