<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Menerbitkan Snap Token aman untuk memicu jendela pop-up pembayaran di browser customer
     */
    public function generateSnapToken(Order $order): ?string
    {
        try {
            $transactionDetails = [
                'order_id' => $order->order_number,
                'gross_amount' => (int) ($order->total_amount + $order->shipping_cost),
            ];

            $customerDetails = [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ];

            $baseUrl = config('midtrans.tunnel_url') ?: rtrim(config('app.url'), '/');

            $payload = [
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
                'notification_url' => "{$baseUrl}/webhooks/midtrans",
                'callbacks' => [
                    'finish' => rtrim(config('app.url'), '/') . '/checkout/finish',
                ],
                'expiry' => [
                    'start_time' => date("Y-m-d H:i:s O"),
                    'unit' => 'day',
                    'duration' => 1,
                ],
            ];

            return Snap::getSnapToken($payload);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Midtrans Gagal Terhubung. Mengaktifkan Jalur Cadangan Manual. Pesan: ' . $e->getMessage());
            return null;
        }
    }
}
