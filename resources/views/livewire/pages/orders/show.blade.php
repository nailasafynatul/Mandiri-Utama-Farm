<?php

use function Livewire\Volt\{state, mount};
use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;

state(['order']);

mount(function (Order $order) {
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }
    $this->order = $order->load('items.product');
});

$pemicuPembayaran = function () {
    if ($this->order->payment_status === PaymentStatus::Unpaid && $this->order->snap_token) {
        $this->dispatch('buka-snap', token: $this->order->snap_token);
    } else {
        session()->flash('error', 'Token pembayaran tidak tersedia.');
    }
};

$konfirmasiBayarManual = function () {
    if ($this->order->payment_status === PaymentStatus::Unpaid) {
        $this->order->update([
            'payment_status' => PaymentStatus::Paid,
            'status' => OrderStatus::Processing
        ]);

        foreach ($this->order->items as $item) {
            if ($item->product) {
                $item->product->decrement('stock', $item->quantity);
            }
        }

        $this->order->assignWaybillIfNeeded();

        session()->flash('success', 'Konfirmasi transfer manual berhasil.');
        $this->order = $this->order->fresh();
    }
};
?>
<div
    x-data="{
        countdown: 0,
        countdownText: '',
        statusUpdated: false,
        init() {
            window.addEventListener('buka-snap', (event) => {
                const token = event.detail.token;
                if (typeof window.snap !== 'undefined') {
                    window.snap.pay(token, {
                        onSuccess: (result) => {
                            fetch('/orders/{{ $order->id }}/mark-paid', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            }).then(() => {
                                this.statusUpdated = true;
                                this.startCountdown();
                            });
                        },
                        onPending: (result) => {
                            window.location.reload();
                        },
                        onError: (result) => {
                            alert('Pembayaran gagal atau dibatalkan.');
                            window.location.reload();
                        },
                        onClose: () => {
                            window.location.reload();
                        }
                    });
                } else {
                    alert('Midtrans SDK belum siap. Refresh halaman.');
                }
            });
        },
        startCountdown() {
            this.countdown = 5;
            this.countdownText = 'Status pembayaran akan diperbarui dalam ' + this.countdown + ' detik...';
            const timer = setInterval(() => {
                this.countdown--;
                if (this.countdown > 0) {
                    this.countdownText = 'Status pembayaran akan diperbarui dalam ' + this.countdown + ' detik...';
                } else {
                    clearInterval(timer);
                    this.countdownText = 'Pembayaran berhasil! Mengalihkan...';
                    setTimeout(() => {
                        window.location.href = '/checkout/finish?order_id={{ $order->id }}';
                    }, 800);
                }
            }, 1000);
        }
    }"
    class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    <div x-show="countdown > 0 || (countdown === 0 && statusUpdated)" x-transition style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-10 text-center shadow-2xl max-w-md mx-4">
            <div class="mx-auto w-20 h-20 bg-green-100 dark:bg-green-900/50 rounded-full flex items-center justify-center mb-6">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="text-xl font-black text-gray-900 dark:text-white mb-3">Pembayaran Berhasil!</h2>
            <p class="text-gray-600 dark:text-zinc-400 mb-6" x-text="countdownText"></p>
            <div class="w-full bg-gray-200 dark:bg-zinc-700 rounded-full h-2 overflow-hidden">
                <div class="bg-green-500 h-2 rounded-full transition-all duration-1000 ease-linear"
                     :style="'width: ' + ((5 - countdown) / 5 * 100) + '%'"></div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-gray-100 dark:border-zinc-700 shadow-sm space-y-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b dark:border-zinc-700 pb-4">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nomor Pesanan</span>
                <h1 class="text-2xl font-black text-gray-900 dark:text-white tracking-tight">{{ $order->order_number }}</h1>
                <span class="text-xs text-gray-500 block mt-1">Dibuat pada: {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="px-4 py-1.5 text-xs font-bold rounded-full border {{ $order->customer_status_color }} uppercase tracking-wider">
                    {{ $order->customer_status_label }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-2">Kurir Pengiriman</h3>
                <p class="text-gray-600 dark:text-zinc-400 capitalize font-medium">{{ $order->courier }} - Paket Layanan {{ $order->service }}</p>
                @if($order->waybill_number)
                    <p class="text-gray-800 font-bold mt-1 text-xs bg-gray-100 dark:bg-zinc-800 px-2 py-1 rounded w-fit dark:text-zinc-200">
                        No. Resi Pengiriman: {{ $order->waybill_number }}
                    </p>
                @else
                    <p class="text-gray-400 text-xs mt-1 italic">Nomor resi pengiriman akan diperbarui oleh admin setelah barang dikirim.</p>
                @endif
            </div>
            <div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-2">Informasi Pembeli</h3>
                <p class="text-gray-600 dark:text-zinc-400 font-medium">{{ $order->user->name }} ({{ $order->user->email }})</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-gray-100 dark:border-zinc-700 shadow-sm divide-y dark:divide-zinc-700">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white pb-3">Daftar Barang Belanja</h2>
            @foreach($order->items as $item)
                <div class="py-4 flex gap-4 items-center justify-between" wire:key="order-item-{{ $item->id }}">
                    <div class="flex items-center gap-4">
                        @if($item->product && $item->product->image_path)
                            <img src="{{ asset('storage/' . $item->product->image_path) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-xl border dark:border-zinc-700">
                        @else
                            <div class="w-16 h-16 bg-gray-100 dark:bg-zinc-800 flex items-center justify-center text-gray-400 rounded-xl text-xs">Tidak Ada Foto</div>
                        @endif
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-zinc-100 text-sm">{{ $item->product->name ?? 'Produk Dihapus' }}</h4>
                            <span class="text-xs text-gray-400 block mt-0.5">{{ $item->quantity }} unit x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <span class="font-bold text-gray-800 dark:text-zinc-200 text-sm">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-gray-100 dark:border-zinc-700 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white border-b dark:border-zinc-700 pb-2">Rincian Invoice</h2>
            <div class="space-y-2.5 text-xs">
                <div class="flex justify-between text-gray-600 dark:text-zinc-400">
                    <span>Subtotal Produk</span>
                    <span class="font-semibold text-gray-800 dark:text-zinc-200">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600 dark:text-zinc-400 border-b dark:border-zinc-700 pb-3">
                    <span>Ongkos Kirim</span>
                    <span class="font-semibold text-gray-800 dark:text-zinc-200">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm font-black text-gray-900 dark:text-white pt-1">
                    <span>Grand Total</span>
                    <span class="text-green-600 text-base font-black">Rp {{ number_format($order->total_amount + $order->shipping_cost, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 pt-2">
                @if (session()->has('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-xl text-center">
                        {{ session('success') }}
                    </div>
                @endif

                @if($order->payment_status === PaymentStatus::Unpaid)
                    <div class="space-y-4">
                        @if($order->snap_token)
                            <button wire:click="pemicuPembayaran"
                                    class="w-full py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-2xl transition shadow-md">
                                Bayar Sekarang
                            </button>
                        @endif

                        <div class="relative flex py-2 items-center">
                            <div class="flex-grow border-t border-gray-200 dark:border-zinc-700"></div>
                            <span class="flex-shrink mx-4 text-xs font-bold text-gray-400">ATAU</span>
                            <div class="flex-grow border-t border-gray-200 dark:border-zinc-700"></div>
                        </div>

                        <div class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 rounded-2xl p-5">
                            <button wire:click="konfirmasiBayarManual"
                                    class="w-full py-3.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl">
                                Konfirmasi Manual
                            </button>
                        </div>
                    </div>
                @elseif($order->payment_status === PaymentStatus::Paid)
                    <div class="py-6 bg-green-100 text-green-700 rounded-2xl text-center font-bold">
                        Pembayaran Lunas
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"></script>
</div>
