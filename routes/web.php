<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\CanteenController;

// ─── Public Routes ───
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/search', [MenuController::class, 'liveSearch'])->name('menu.liveSearch');
Route::get('/menu/{menu}', [MenuController::class, 'show'])->name('menu.show');

// ─── Canteen/Store Browsing ───
Route::get('/kantin', [CanteenController::class, 'index'])->name('canteen.index');
Route::get('/kantin/{store}', [CanteenController::class, 'show'])->name('canteen.show');

// ─── Guest Routes ───
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Google OAuth
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

    // Quick Login (development only)
    Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');
});

// ─── Authenticated Routes ───
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ─── Customer-Only Routes (Pembeli) ───
Route::middleware(['auth', 'customer'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{menu}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Orders
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Balance / Saldo Virtual
    Route::get('/balance', [BalanceController::class, 'index'])->name('balance.index');
    Route::post('/balance/topup', [BalanceController::class, 'topup'])->name('balance.topup');
});

// ─── Admin Routes ───
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Categories
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('admin.categories.create');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    Route::post('/categories/upload-image', [AdminController::class, 'uploadCategoryImage'])->name('admin.categories.uploadImage');

    // Menus
    Route::get('/menus', [AdminController::class, 'menus'])->name('admin.menus');
    Route::get('/menus/create', [AdminController::class, 'createMenu'])->name('admin.menus.create');
    Route::post('/menus', [AdminController::class, 'storeMenu'])->name('admin.menus.store');
    Route::get('/menus/{menu}/edit', [AdminController::class, 'editMenu'])->name('admin.menus.edit');
    Route::put('/menus/{menu}', [AdminController::class, 'updateMenu'])->name('admin.menus.update');
    Route::delete('/menus/{menu}', [AdminController::class, 'deleteMenu'])->name('admin.menus.delete');
    Route::post('/menus/upload-image', [AdminController::class, 'uploadMenuImage'])->name('admin.menus.uploadImage');

    // Orders
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.updateStatus');
    Route::patch('/orders/{order}/payment', [AdminController::class, 'updatePaymentStatus'])->name('admin.orders.updatePayment');
    Route::post('/orders/pickup/lookup', [AdminController::class, 'pickupLookup'])->name('admin.pickup.lookup');
    Route::post('/orders/pickup/confirm/{order}', [AdminController::class, 'pickupConfirm'])->name('admin.pickup.confirm');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');

    // Top-Up Requests
    Route::get('/topups', [AdminController::class, 'topupRequests'])->name('admin.topups');
    Route::patch('/topups/{topupRequest}/approve', [AdminController::class, 'approveTopup'])->name('admin.topups.approve');
    Route::patch('/topups/{topupRequest}/reject', [AdminController::class, 'rejectTopup'])->name('admin.topups.reject');

    // Stores / Kantin
    Route::get('/stores', [AdminController::class, 'stores'])->name('admin.stores');
    Route::get('/stores/create', [AdminController::class, 'createStore'])->name('admin.stores.create');
    Route::post('/stores', [AdminController::class, 'storeStore'])->name('admin.stores.store');
    Route::get('/stores/{store}', [AdminController::class, 'showStore'])->name('admin.stores.show');
    Route::get('/stores/{store}/edit', [AdminController::class, 'editStore'])->name('admin.stores.edit');
    Route::put('/stores/{store}', [AdminController::class, 'updateStore'])->name('admin.stores.update');
    Route::delete('/stores/{store}', [AdminController::class, 'deleteStore'])->name('admin.stores.delete');

    // Sellers / Penjual
    Route::get('/sellers', [AdminController::class, 'sellers'])->name('admin.sellers');
    Route::get('/sellers/create', [AdminController::class, 'createSeller'])->name('admin.sellers.create');
    Route::post('/sellers', [AdminController::class, 'storeSeller'])->name('admin.sellers.store');
    Route::get('/sellers/{user}/edit', [AdminController::class, 'editSeller'])->name('admin.sellers.edit');
    Route::put('/sellers/{user}', [AdminController::class, 'updateSeller'])->name('admin.sellers.update');
    Route::delete('/sellers/{user}', [AdminController::class, 'deleteSeller'])->name('admin.sellers.delete');

    // Buyers / Pembeli
    Route::get('/buyers', [AdminController::class, 'buyers'])->name('admin.buyers');
    Route::get('/buyers/create', [AdminController::class, 'createBuyer'])->name('admin.buyers.create');
    Route::post('/buyers', [AdminController::class, 'storeBuyer'])->name('admin.buyers.store');
    Route::get('/buyers/{user}/edit', [AdminController::class, 'editBuyer'])->name('admin.buyers.edit');
    Route::put('/buyers/{user}', [AdminController::class, 'updateBuyer'])->name('admin.buyers.update');
    Route::delete('/buyers/{user}', [AdminController::class, 'deleteBuyer'])->name('admin.buyers.delete');

    // Store Finance / Setoran
    Route::get('/stores/{store}/finance', [AdminController::class, 'storeFinance'])->name('admin.stores.finance');
    Route::post('/stores/{store}/deposit', [AdminController::class, 'createDeposit'])->name('admin.stores.deposit');
    Route::patch('/withdrawals/{withdrawal}/approve', [AdminController::class, 'approveWithdrawal'])->name('admin.withdrawals.approve');
    Route::patch('/withdrawals/{withdrawal}/reject', [AdminController::class, 'rejectWithdrawal'])->name('admin.withdrawals.reject');
    Route::post('/settings/tax', [AdminController::class, 'updateTaxRate'])->name('admin.tax.update');
});

// ─── Seller Routes ───
Route::middleware(['auth', 'seller'])->prefix('seller')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');

    // Products
    Route::get('/products', [SellerController::class, 'products'])->name('seller.products');
    Route::get('/products/create', [SellerController::class, 'createProduct'])->name('seller.products.create');
    Route::post('/products', [SellerController::class, 'storeProduct'])->name('seller.products.store');
    Route::get('/products/{menu}/edit', [SellerController::class, 'editProduct'])->name('seller.products.edit');
    Route::put('/products/{menu}', [SellerController::class, 'updateProduct'])->name('seller.products.update');
    Route::delete('/products/{menu}', [SellerController::class, 'deleteProduct'])->name('seller.products.delete');
    Route::post('/products/upload-image', [SellerController::class, 'uploadProductImage'])->name('seller.products.uploadImage');

    // Orders
    Route::get('/orders', [SellerController::class, 'orders'])->name('seller.orders');
    Route::get('/orders/{order}', [SellerController::class, 'showOrder'])->name('seller.orders.show');
    Route::patch('/orders/{order}/status', [SellerController::class, 'updateOrderStatus'])->name('seller.orders.updateStatus');
    Route::patch('/orders/{order}/payment', [SellerController::class, 'updatePaymentStatus'])->name('seller.orders.updatePayment');

    // Pickup Verification
    Route::post('/pickup/lookup', [SellerController::class, 'pickupLookup'])->name('seller.pickup.lookup');
    Route::post('/pickup/confirm/{order}', [SellerController::class, 'pickupConfirm'])->name('seller.pickup.confirm');

    // Reports
    Route::get('/reports', [SellerController::class, 'reports'])->name('seller.reports');

    // Finance
    Route::get('/finance', [SellerController::class, 'finance'])->name('seller.finance');
    Route::post('/finance/withdrawal', [SellerController::class, 'requestWithdrawal'])->name('seller.withdrawal.request');

    // Store Profile
    Route::get('/profile', [SellerController::class, 'profile'])->name('seller.profile');
    Route::put('/profile', [SellerController::class, 'updateProfile'])->name('seller.profile.update');
});
