<?php

use function Livewire\Volt\{mount, state};

state([
    'order' => null,
]);

mount(function () {
    $orderId = request()->query('order_id');

    if ($orderId) {
        $this->order = \App\Models\Order::where('id', $orderId)
            ->where('user_id', auth()->id())
            ->first();
    }

    if (! $this->order) {
        $this->order = \App\Models\Order::where('user_id', auth()->id())
            ->latest()
            ->first();
    }
});

?>

<div class="min-h-screen bg-gray-50 dark:bg-zinc-950 py-12">
    <div class="max-w-lg mx-auto px-4">
        <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-xl p-10 text-center">

            <!-- Icon Sukses -->
            <div class="mx-auto w-24 h-24 bg-green-100 dark:bg-green-900/50 rounded-2xl flex items-center justify-center mb-8">
                <span class="text-6xl"></span>
            </div>

            <h1 class="text-3xl font-black text-gray-900 dark:text-white mb-3">
                Pembayaran Berhasil!
            </h1>

            <p class="text-gray-600 dark:text-zinc-400 mb-8 leading-relaxed">
                Terima kasih telah berbelanja.<br>
                Pesanan Anda sedang diproses dan akan segera dikirim.
            </p>

            @if ($this->order)
                <div class="bg-gray-50 dark:bg-zinc-800 rounded-2xl p-6 text-left mb-8">
                    <div class="text-sm space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. Pesanan</span>
                            <span class="font-bold text-gray-900 dark:text-white">{{ $this->order->order_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Total Bayar</span>
                            <span class="font-bold text-gray-900 dark:text-white">
                                Rp {{ number_format($this->order->total_amount + $this->order->shipping_cost, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status</span>
                            <span class="px-3 py-1 text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-400 rounded-full">
                                LUNAS
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-4">
                <a href="{{ route('orders.index') }}"
                   class="block w-full py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-2xl transition">
                    Lihat Daftar Pesanan
                </a>

                <a href="{{ route('home') }}"
                   class="block w-full py-4 border border-gray-300 dark:border-zinc-700 hover:bg-gray-50 dark:hover:bg-zinc-800 font-medium rounded-2xl transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

    
    </div>
</div>
