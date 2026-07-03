<?php

use function Livewire\Volt\{state, computed};
use App\Services\CartService;

// Mengambil instansiasi CartService menggunakan pembantu app() bawaan Laravel
$cartItems = computed(fn() => app(CartService::class)->getCart());
$totalPrice = computed(fn() => app(CartService::class)->getTotalPrice());
$totalWeight = computed(fn() => app(CartService::class)->getTotalWeight());

$updateQuantity = function (int $productId, int $qty) {
    try {
        app(CartService::class)->update($productId, $qty);
        $this->dispatch('cart-updated');
    } catch (\Exception $e) {
        session()->flash('error', $e->getMessage());
    }
};

$removeItem = function (int $productId) {
    app(CartService::class)->remove($productId);
    $this->dispatch('cart-updated');
};
?>

{{-- WAJIB DIBUNGKUS SATU DIV UTAMA PALING LUAR UNTUK LIVEWIRE V4 --}}
<div class="py-6 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <flux:main>
            <div class="py-6 bg-gray-50 dark:bg-zinc-800 min-h-screen rounded-2xl">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h1 class="text-2xl font-black text-gray-900 dark:text-white mb-6">Keranjang Belanja</h1>

                    @if (session()->has('error'))
                        <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 rounded-xl text-sm font-medium shadow-sm border dark:border-zinc-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(empty($this->cartItems))
                        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-12 text-center border dark:border-zinc-700 shadow-sm">
                            <p class="text-gray-500 dark:text-zinc-400 font-medium mb-4">Keranjang belanja Anda masih kosong.</p>
                            <a href="/catalog" class="inline-flex px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl transition shadow-sm text-sm" wire:navigate>
                                Mulai Belanja Ternak & Produk
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            
                            <!-- Daftar Item di Keranjang -->
                            <div class="lg:col-span-2 space-y-4">
                                @foreach($this->cartItems as $item)
                                    <div class="bg-white dark:bg-zinc-900 rounded-2xl p-4 border border-gray-100 dark:border-zinc-700 shadow-sm flex gap-4 items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            @if($item['image'])
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-xl border dark:border-zinc-700">
                                            @else
                                                <div class="w-20 h-20 bg-gray-100 dark:bg-zinc-800 flex items-center justify-center text-gray-400 rounded-xl text-xs">No Pic</div>
                                            @endif
                                            <div>
                                                <h3 class="font-bold text-gray-900 dark:text-zinc-100 text-base">{{ $item['name'] }}</h3>
                                                <span class="text-sm font-bold text-green-600 block mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                                @if(isset($item['category_slug']) && $item['category_slug'] === 'hewan-ternak')
                                                <span class="text-xs text-gray-400 block mt-0.5">Berat Satuan: {{ number_format($item['weight'] / 1000, 2, ',', '.') }} Kg</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Kontrol Kuantitas Belanja -->
                                        <div class="flex flex-col sm:flex-row items-end sm:items-center gap-4">
                                            <div class="flex items-center border border-gray-300 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-800">
                                                <button wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})" class="px-2 py-1 bg-gray-50 dark:bg-zinc-700 hover:bg-gray-100 dark:hover:bg-zinc-600 text-gray-600 dark:text-zinc-300 font-bold transition text-xs">-</button>
                                                <span class="px-3 py-1 text-xs font-bold text-gray-800 dark:text-zinc-200 w-10 text-center">{{ $item['quantity'] }}</span>
                                                <button wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})" class="px-2 py-1 bg-gray-50 dark:bg-zinc-700 hover:bg-gray-100 dark:hover:bg-zinc-600 text-gray-600 dark:text-zinc-300 font-bold transition text-xs">+</button>
                                            </div>
                                            <button wire:click="removeItem({{ $item['id'] }})" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition" title="Hapus Produk">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1-1 v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Ringkasan Invoice Belanja -->
                            <div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-gray-100 dark:border-zinc-700 shadow-sm h-fit space-y-4">
                                <h2 class="text-lg font-black text-gray-900 dark:text-zinc-100 border-b dark:border-zinc-700 pb-2">Ringkasan Belanja</h2>
                                
                                <div class="space-y-2 text-sm">
                                    @php
                                        $hasTernak = collect($this->cartItems)->contains(fn($item) => isset($item['category_slug']) && $item['category_slug'] === 'hewan-ternak');
                                    @endphp
                                    @if($hasTernak)
                                    <div class="flex justify-between text-gray-600 dark:text-zinc-400">
                                        <span>Estimasi Berat Total</span>
                                        <span class="font-bold text-gray-800 dark:text-zinc-200">
                                                 {{ number_format($this->totalWeight / 1000, 2, ',', '.') }} Kg</span>
                                    </div>
                                    @endif
                                    <!-- <div class="flex justify-between text-gray-600 dark:text-zinc-400 border-b dark:border-zinc-700 pb-4">
                                        <span>Total Harga Barang</span>
                                        <span class="font-semibold text-gray-800 dark:text-zinc-200">Rp {{ number_format($this->totalPrice, 0, ',', '.') }}</span>
                                    </div> -->
                                    <div class="flex justify-between  font-black text-gray-900 dark:text-zinc-100 pt-2">
                                        <span>Subtotal Produk</span>
                                        <span class="text-green-600">Rp {{ number_format($this->totalPrice, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <a href="/checkout" class="w-full py-3.5 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold shadow-md block text-center text-sm transition mt-6" wire:navigate>
                                  Checkout
                                    </a>
                            </div>

                        </div>
                    @endif
                </div>
            </div>
        </flux:main>
    
</div>