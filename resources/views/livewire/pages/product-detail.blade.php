<?php

use function Livewire\Volt\{state, mount};
use App\Models\Product;
use App\Services\CartService;

state(['product', 'quantity' => 1]);

mount(function (Product $product) {
    $this->product = $product;
});

$increment = function () {
    if ($this->quantity < $this->product->stock) {
        $this->quantity++;
    }
};

$decrement = function () {
    if ($this->quantity > 1) {
        $this->quantity--;
    }
};

$addToCart = function (CartService $cartService) {
    try {
        $cartService->add($this->product->id, $this->quantity);
        $this->dispatch('cart-updated');
        $this->dispatch('cart-toast', name: $this->product->name, image: $this->product->image_path ? asset('storage/' . $this->product->image_path) : '');
    } catch (\Exception $e) {
        session()->flash('error', $e->getMessage());
    }
};
?>

<div>
        <div class="py-6 bg-gray-50 min-h-screen rounded-2xl">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                
                @if (session()->has('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-xl text-sm font-medium shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-xl text-sm font-medium shadow-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-2xl border">
                            @else
                                <div class="w-full h-96 bg-gray-100 flex items-center justify-center text-gray-400 rounded-2xl">Tidak ada foto</div>
                            @endif
                        </div>

                        <div class="flex flex-col justify-between">
                            <div>
                                <span class="text-xs font-bold text-green-600 uppercase tracking-widest">{{ $product->category->name }}</span>
                                <h1 class="text-3xl font-black text-gray-900 mt-2">{{ $product->name }}</h1>
                                
                                <div class="mt-4 p-4 bg-gray-50 rounded-2xl flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-500">Harga Satuan</span>
                                    <span class="text-2xl font-black text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-4 text-sm border-b pb-4">
                                    <div>
                                        <span class="text-gray-500 block">Ketersediaan Stok</span>
                                        <span class="font-bold text-gray-800">{{ $product->stock }} Unit</span>
                                    </div>
                                    @if($product->category->slug === 'hewan-ternak')
                                    <div>
                                        <span class="text-gray-500 block">Berat Satuan</span>
                                        <span class="font-bold text-gray-800">{{ number_format($product->weight, 0, ',', '.') }} Kg</span>
                                    </div>
                                    @endif
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <span class="text-sm font-bold text-gray-900 block mb-2">Deskripsi Produk</span>
                                    <div class="text-gray-600 text-sm leading-relaxed prose prose-sm max-w-none">
                                        {!! $product->description !!}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 pt-4 border-t border-gray-100">
                                @if($product->stock > 0)
                                    <div class="flex items-center gap-4 mb-4">
                                        <span class="text-sm font-bold text-gray-700">Jumlah:</span>
                                        <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden bg-white">
                                            <button wire:click="decrement" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 font-bold transition text-gray-600">-</button>
                                            <span class="px-4 py-1 text-sm font-bold text-gray-800 w-12 text-center">{{ $quantity }}</span>
                                            <button wire:click="increment" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 font-bold transition text-gray-600">+</button>
                                        </div>
                                    </div>

                                    <button wire:click="addToCart" class="w-full py-4 bg-green-600 hover:bg-green-700 text-white rounded-2xl font-bold transition">
                                        Masukkan ke Keranjang
                                    </button>
                                @else
                                    <div class="w-full py-4 bg-gray-200 text-gray-500 text-center font-bold rounded-2xl cursor-not-allowed">Stok Habis</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

</div>

