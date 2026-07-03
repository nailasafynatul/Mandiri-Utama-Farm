<?php

use function Livewire\Volt\{state, mount, computed, action};
use App\Services\CartService;
use App\Services\MidtransService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

state([
    'address'      => '',
    'courier'      => '',
    'shippingCost' => 15000,
    'serviceName'  => 'REG',
]);

$cartItems   = computed(fn() => app(CartService::class)->getCart());
$totalPrice  = computed(fn() => app(CartService::class)->getTotalPrice());
$grandTotal  = computed(fn() => $this->totalPrice + $this->shippingCost);

mount(function () {
    if (empty(app(CartService::class)->getCart())) {
        return redirect()->to('/cart');
    }
    
    $this->address = auth()->user()->address ?? '';
});

// Pilih Kurir + Update Ongkir Manual
$pilihKurir = action(function () {
    $costs = [
        'jne'  => 15000,
        'pos'  => 12000,
        'tiki' => 18000,
    ];

    $this->shippingCost = $costs[$this->courier] ?? 15000;
    $this->serviceName  = strtoupper($this->courier) . ' REG';
});

// Place Order
$placeOrder = action(function (MidtransService $midtransService) {
    $this->validate([
        'address' => 'required|string|min:10',
        'courier' => 'required',
    ], [
        'address.required' => 'Alamat lengkap wajib diisi.',
        'address.min'      => 'Alamat minimal 10 karakter.',
        'courier.required' => 'Silakan pilih kurir.',
    ]);

    try {
        $order = DB::transaction(function () {
            // Update user address if it has changed
            if (auth()->user()->address !== $this->address) {
                auth()->user()->update(['address' => $this->address]);
            }

            $order = Order::create([
                'user_id'        => auth()->id(),
                'order_number'   => 'TRX-' . strtoupper(Str::random(10)),
                'status'         => OrderStatus::Pending,
                'payment_status' => PaymentStatus::Unpaid,
                'total_amount'   => app(CartService::class)->getTotalPrice(),
                'shipping_cost'  => $this->shippingCost,
                'courier'        => strtoupper($this->courier),
                'service'        => $this->serviceName,
            ]);

            foreach (app(CartService::class)->getCart() as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);
            }

            return $order;
        });

        $snapToken = $midtransService->generateSnapToken($order);
        $order->update(['snap_token' => $snapToken]);

        app(CartService::class)->clear();
        $this->dispatch('cart-updated');

        return redirect()->to('/orders/' . $order->id);

    } catch (\Exception $e) {
        session()->flash('error', 'Gagal memproses pesanan: ' . $e->getMessage());
    }
});
?>

<div class="py-6 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-black text-gray-900 dark:text-white mb-6 uppercase tracking-tight">Checkout</h1>

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        <!-- Form Kiri -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-gray-100 dark:border-zinc-700 shadow-sm space-y-6">
            <h2 class="text-lg font-bold border-b dark:border-zinc-700 pb-3">Alamat Pengiriman</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-zinc-300 mb-2">Alamat Lengkap</label>
                <textarea wire:model="address" rows="4"
                          class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 rounded-2xl focus:ring-2 focus:ring-green-500"
                          placeholder="Jl. Example No. 123, RT/RW, Kelurahan..."></textarea>
                @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-zinc-300 mb-2">Pilih Kurir</label>
                <select wire:model="courier" wire:change="pilihKurir"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 rounded-2xl focus:ring-2 focus:ring-green-500">
                    <option value="">-- Pilih Kurir --</option>
                    <option value="jne">JNE - Rp 15.000</option>
                    <option value="pos">POS Indonesia - Rp 12.000</option>
                    <option value="tiki">TIKI - Rp 18.000</option>
                </select>
                @error('courier') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="text-sm text-gray-600">
                Ongkir: <span class="font-bold text-gray-900 dark:text-white">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Ringkasan Kanan -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-gray-100 dark:border-zinc-700 shadow-sm h-fit space-y-4">
            <h2 class="text-lg font-bold border-b dark:border-zinc-700 pb-3">Ringkasan Pesanan</h2>

            <div class="max-h-60 overflow-y-auto space-y-3">
                @foreach($this->cartItems as $item)
                    <div class="flex justify-between text-sm">
                        <div>
                            <span class="font-medium">{{ $item['name'] }}</span><br>
                            <span class="text-gray-500">{{ $item['quantity'] }} × Rp {{ number_format($item['price']) }}</span>
                        </div>
                        <span class="font-medium">Rp {{ number_format($item['price'] * $item['quantity']) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t dark:border-zinc-700 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($this->totalPrice) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ongkos Kirim</span>
                    <span>Rp {{ number_format($this->shippingCost) }}</span>
                </div>
                <div class="flex justify-between font-bold text-base pt-3 border-t dark:border-zinc-700">
                    <span>Total Pembayaran</span>
                    <span class="text-green-600">Rp {{ number_format($this->grandTotal) }}</span>
                </div>
            </div>

            <button wire:click="placeOrder"
                    class="w-full mt-6 py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-2xl transition">
                Bayar Sekarang
            </button>
        </div>
    </div>
</div>
