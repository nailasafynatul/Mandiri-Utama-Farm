<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        // 1. TAMBAHKAN VALIDASI PAYLOAD KOSONG (Khusus untuk tombol Save/Test di Dasbor Midtrans)
        if (empty($request->all()) || ! $request->has('order_id')) {
            Log::info('🔗 Midtrans Webhook: Tes koneksi berhasil.');

            return response()->json(['status' => 'success', 'message' => 'Connected'], 200);
        }

        $serverKey = config('midtrans.server_key');

        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        // Trik desimal yang Anda buat sudah bagus untuk payload seperti GoPay (.00)
        $cleanGrossAmount = str_contains($grossAmount, '.')
            ? explode('.', $grossAmount)[0]
            : $grossAmount;

        $hashed = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
        $fallbackHashed = hash('sha512', $orderId.$statusCode.$cleanGrossAmount.$serverKey);

        if ($signatureKey !== $hashed && $signatureKey !== $fallbackHashed) {
            Log::warning("⚠️ Signature tidak valid untuk order #{$orderId}");

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // 2. KHUSUS NOTIFIKASI SIMULASI BAWAAN MIDTRANS
        // Payload test dari Midtrans menggunakan order_id: "payment_notif_test_G..."
        // Jika data ini masuk, jangan cari ke database karena pasti tidak ada (memicu 404). Langsung return 200.
        if (str_starts_with($orderId, 'payment_notif_test_')) {
            Log::info("🧪 Midtrans Webhook: Simulasi notifikasi sukses diterima untuk ID: {$orderId}");

            return response()->json(['status' => 'success', 'message' => 'Test notification processed'], 200);
        }

        // 3. PROSES TRANSAKSI NYATA CUSTOMER
        $order = Order::where('order_number', $orderId)->first();

        if (! $order) {
            Log::error("❌ Order #{$orderId} tidak ditemukan di database.");

            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        $transactionStatus = $request->input('transaction_status');
        $paymentType = $request->input('payment_type');
        $fraudStatus = $request->input('fraud_status');

        Log::info("📨 Webhook diterima: Order #{$orderId}, status: {$transactionStatus}");

        try {
            if ($transactionStatus === 'settlement' ||
                ($transactionStatus === 'capture' && $paymentType === 'credit_card' && $fraudStatus === 'accept')) {

                $order->update([
                    'payment_status' => PaymentStatus::Paid,
                    'status' => OrderStatus::Processing,
                ]);
                $order->assignWaybillIfNeeded();
                Log::info("✅ Order #{$orderId} LUNAS.");

            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {

                $order->update([
                    'payment_status' => PaymentStatus::Failed,
                    'status' => OrderStatus::Cancelled,
                ]);
                Log::info("❌ Order #{$orderId} GAGAL/EXPIRED.");
            }

            // ✅ Selalu return 200 agar Midtrans tidak mengirim ulang
            return response()->json(['status' => 'success'], 200);

        } catch (\Exception $ex) {
            Log::error('❌ DB Error: '.$ex->getMessage());

            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    public function handleNotification(Request $request)
    {         // Anda bisa menggunakan metode ini untuk menangani notifikasi dengan cara yang lebih manual jika diperlukan
        // Namun, jika __invoke sudah menangani semua logika, Anda bisa mengabaikan metode ini atau menghapusnya
        Log::info('Midtrans Notification Endpoint Hit: '.json_encode($request->all()));

        return response()->json(['status' => 'success', 'message' => 'Notification received'], 200);
    }
}
