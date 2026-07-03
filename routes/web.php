<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\MidtransWebhookController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Volt::route('/', 'pages.home')->name('home');

Volt::route('/catalog', 'pages.catalog')
    ->name('catalog');

Volt::route('/products/{product:slug}', 'pages.product-detail')
    ->name('product.show');

Volt::route('/cart', 'pages.cart')
    ->name('cart');

Volt::route('/tentang', 'pages.tentang')
    ->name('tentang');

Volt::route('/bantuan', 'pages.bantuan')
    ->name('bantuan');

/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/auth/google', [
        SocialiteController::class,
        'redirectToGoogle'
    ])->name('auth.google');

    Route::get('/auth/google/callback', [
        SocialiteController::class,
        'handleGoogleCallback'
    ])->name('auth.google.callback');
});

/*
|--------------------------------------------------------------------------
| CUSTOMER AREA
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'customer',
])->group(function () {

    Volt::route('/checkout', 'pages.checkout')
        ->name('checkout');

    Volt::route('/orders', 'pages.orders.index')
        ->name('orders.index');

    Volt::route('/orders/{order}', 'pages.orders.show')
        ->name('orders.show');

    Volt::route(
        '/checkout/finish',
        'pages.customer.checkout-success'
    )->name('checkout.finish');

    Route::post('/orders/{order}/mark-paid', function (Order $order) {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === PaymentStatus::Unpaid) {
            $order->update([
                'payment_status' => PaymentStatus::Paid,
                'status' => OrderStatus::Processing,
            ]);
            $order->assignWaybillIfNeeded();
        }

        return response()->json(['status' => 'ok']);
    })->name('orders.mark-paid');

    Route::get('/profile', function () {
        return redirect()->route('orders.index');
    })->name('profile.edit');
});

/*
|--------------------------------------------------------------------------
| MIDTRANS
|--------------------------------------------------------------------------
*/

Route::post(
    '/webhooks/midtrans',
    MidtransWebhookController::class
);

Route::post(
    '/midtrans/notification',
    [MidtransWebhookController::class, 'handleNotification']
);

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect('/admin');
    }

    return redirect()->route('home');

})->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN CUSTOM ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/orders/{order}/invoice', \App\Http\Controllers\Admin\InvoiceController::class)
        ->name('admin.orders.invoice');
});