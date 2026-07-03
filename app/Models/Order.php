<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model {
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'order_number', 'status', 'payment_status',
        'total_amount', 'shipping_cost', 'courier', 'service',
        'waybill_number', 'snap_token'
    ];

    // Menggunakan Enum casting PHP 8.1+ sesuai best practice Anda
    protected $casts = [
        'status' => OrderStatus::class,
        'payment_status' => PaymentStatus::class,
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateWaybillNumber(): string
    {
        return 'MU/' . date('Ymd') . '/' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    public function assignWaybillIfNeeded(): void
    {
        if ($this->payment_status === PaymentStatus::Paid && empty($this->waybill_number)) {
            $this->updateQuietly([
                'waybill_number' => static::generateWaybillNumber(),
            ]);
        }
    }

    public function getCustomerStatusLabelAttribute()
    {
        if ($this->status === OrderStatus::Cancelled) {
            return 'Dibatalkan';
        }

        if ($this->payment_status === PaymentStatus::Unpaid) {
            return 'Menunggu Pembayaran';
        }

        if ($this->payment_status === PaymentStatus::Paid && $this->status === OrderStatus::Pending) {
            return 'Menunggu Konfirmasi';
        }

        if ($this->payment_status === PaymentStatus::Paid && $this->status === OrderStatus::Processing) {
            return 'Diproses';
        }

        if ($this->status === OrderStatus::Shipped) {
            return 'Dikirim';
        }

        if ($this->status === OrderStatus::Completed) {
            return 'Selesai';
        }

        return $this->status->getLabel();
    }

    public function getCustomerStatusColorAttribute()
    {
        if ($this->status === OrderStatus::Cancelled) {
            return 'bg-red-50 text-red-600 border-red-200';
        }

        if ($this->payment_status === PaymentStatus::Unpaid) {
            return 'bg-yellow-50 text-yellow-600 border-yellow-200';
        }

        if ($this->payment_status === PaymentStatus::Paid && $this->status === OrderStatus::Pending) {
            return 'bg-blue-50 text-blue-600 border-blue-200';
        }

        if ($this->payment_status === PaymentStatus::Paid && $this->status === OrderStatus::Processing) {
            return 'bg-indigo-50 text-indigo-600 border-indigo-200';
        }

        if ($this->status === OrderStatus::Shipped) {
            return 'bg-purple-50 text-purple-600 border-purple-200';
        }

        if ($this->status === OrderStatus::Completed) {
            return 'bg-green-50 text-green-600 border-green-200';
        }

        return 'bg-gray-50 text-gray-600 border-gray-200';
    }
}
