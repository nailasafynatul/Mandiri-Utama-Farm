<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->unique();
            $table->string('status'); // Cast ke OrderStatus Enum
            $table->string('payment_status'); // Cast ke PaymentStatus Enum
            $table->unsignedInteger('total_amount'); // Total harga produk saja
            $table->unsignedInteger('shipping_cost')->default(0);
            $table->string('courier')->nullable();
            $table->string('service')->nullable();
            $table->string('waybill_number')->nullable(); // Resi pengiriman admin
            $table->string('snap_token')->nullable(); // Untuk Midtrans checkout
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};