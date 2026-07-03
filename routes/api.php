<?php

use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Http\Request;
// 1. Import controller webhook Anda di bagian atas
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 2. Tambahkan rute POST khusus untuk menerima webhook Midtrans
Route::post('/webhooks/midtrans', MidtransWebhookController::class);
