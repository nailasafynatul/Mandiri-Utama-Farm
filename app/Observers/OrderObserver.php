<?php

namespace App\Observers;

use App\Models\Order;
use App\Enums\PaymentStatus;

class OrderObserver
{
    public function updated(Order $order): void
    {
        // Jika status berubah menjadi Paid, kurangi stok hewan ternak / pakan otomatis
        if ($order->isDirty('payment_status') && $order->payment_status === PaymentStatus::Paid) {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->decrement('stock', $item->quantity);
                }
            }
        }
    }
}