<?php

use App\Http\Controllers\PartnerCartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderTrackingController;


// tampilam
Route::get('/', [HomeController::class, 'index']);

// Area partner: wajib login sebagai partner
Route::middleware(['auth', 'role:partner'])->group(function () {
    Route::get('/partner', [PartnerController::class, 'index']);
    Route::get('/partner-product', [HomeController::class, 'partnerProduct']);
    Route::get('/partner-contact', function () {
        return view('partner.partner-contact');
    });
});

// Menampilkan form (publik, agar partner bisa login/daftar)
Route::get('/partner-login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/partner-register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/partner-forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::get('/partner-reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');

// Memproses form (POST)
Route::post('/partner-login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/partner-register', [AuthController::class, 'register'])->middleware('throttle:register');
Route::post('/partner-forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('throttle:password-forgot')
    ->name('password.email');
Route::post('/partner-reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:password-reset')
    ->name('password.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin Dashboard
// Route::redirect('/admin/dashboard', '/admin');

// route untuk halaman keranjang
Route::middleware(['auth', 'role:partner'])->group(function () {
    Route::get('/keranjang', [PartnerCartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [PartnerCartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{product}', [PartnerCartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{product}', [PartnerCartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/partner/checkout', [PartnerController::class, 'checkout'])->name('checkout');
    Route::get('/payment', [PartnerController::class, 'showPayment'])->name('payment.show');
    Route::post('/payment', [PartnerController::class, 'payment'])->name('payment');
    Route::get('/partner/orders', [PartnerController::class, 'orders'])->name('partner.orders');
    Route::get('/partner/orders/{id}', [PartnerController::class, 'orderDetail'])->name('partner.order.detail');
    Route::get('/partner/orders/{order}/tracking', [OrderTrackingController::class, 'show'])->name('partner.orders.tracking');
    Route::get('/partner/dashboard', [PartnerController::class, 'dashboard'])->name('partner.dashboard');
    Route::get('/partner/profile', [PartnerController::class, 'profile'])->name('partner.profile');
    Route::put('/partner/profile', [PartnerController::class, 'updateProfile'])->name('partner.profile.update');
    Route::get('/partner-product/detail/{id}', [PartnerController::class, 'productDetail'])->name('partner.product.detail');
    Route::post('/partner-product/detail/{id}/buy-now', [PartnerController::class, 'buyNow'])->name('partner.buy-now');
    Route::post('/checkout/buy-now/{product}', [PartnerController::class, 'buyNow'])->name('checkout.buy-now');
    Route::get('/payment/status/{order_code}', [PartnerController::class, 'checkPaymentStatus'])->name('payment.status');
    Route::post('/partner/orders/{id}/cancel', [PartnerController::class, 'cancelOrder'])->name('partner.order.cancel');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard', fn () => redirect()->route('admin.dashboard'));
    Route::get('/admin/product/create', [AdminController::class, 'create'])->name('admin.product.create');
    Route::post('/admin/product/store', [AdminController::class, 'store'])->name('admin.product.store');
    Route::get('/admin/product/{id}/edit', [AdminController::class, 'edit'])->name('admin.product.edit');
    Route::put('/admin/product/{id}', [AdminController::class, 'update'])->name('admin.product.update');
    Route::delete('/admin/product/{id}', [AdminController::class, 'destroy'])->name('admin.product.destroy');
    Route::get('/admin/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::patch('/admin/messages/{id}/read', [AdminController::class, 'markMessageRead'])->name('admin.messages.read');
    Route::patch('/admin/messages/{id}/reply', [AdminController::class, 'replyMessage'])->name('admin.messages.reply');
    Route::delete('/admin/messages/{id}', [AdminController::class, 'deleteMessage'])->name('admin.messages.destroy');
    Route::get('/admin/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
    Route::patch('/admin/reviews/{id}/approve', [AdminController::class, 'approveReview'])->name('admin.reviews.approve');
    Route::patch('/admin/reviews/{id}/unapprove', [AdminController::class, 'unapproveReview'])->name('admin.reviews.unapprove');
    Route::patch('/admin/reviews/{id}/reply', [AdminController::class, 'replyReview'])->name('admin.reviews.reply');
    Route::delete('/admin/reviews/{id}', [AdminController::class, 'deleteReview'])->name('admin.reviews.destroy');
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/admin/orders/{id}', [AdminController::class, 'orderDetail'])->name('admin.order.detail');
    Route::patch('/admin/orders/{id}/validate-payment', [AdminController::class, 'validatePayment'])->name('admin.orders.validate');
    Route::patch('/admin/orders/{id}/update-shipping', [AdminController::class, 'updateShipping'])->name('admin.orders.shipping');
    Route::get('/admin/orders/{order}/tracking', [OrderTrackingController::class, 'edit'])->name('admin.orders.tracking');
    Route::put('/admin/orders/{order}/tracking', [OrderTrackingController::class, 'update'])->name('admin.orders.tracking.update');
    Route::patch('/admin/orders/{id}/approve-cancel', [AdminController::class, 'approveCancel'])->name('admin.orders.cancel.approve');
    Route::patch('/admin/orders/{id}/reject-cancel', [AdminController::class, 'rejectCancel'])->name('admin.orders.cancel.reject');
});


Route::view('/about', 'about');
Route::get('/catalog', [HomeController::class, 'catalog']);
Route::get('/catalog/detail/{id}', [HomeController::class, 'showDetail'])->name('catalog.detail');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])
    ->middleware('throttle:contact')
    ->name('contact.send');
Route::post('/reviews', [HomeController::class, 'storeReview'])
    ->middleware(['auth', 'throttle:review'])
    ->name('review.store');
