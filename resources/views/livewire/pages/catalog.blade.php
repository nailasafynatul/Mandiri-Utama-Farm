<?php

use function Livewire\Volt\{state, computed};
use App\Models\Product;
use App\Models\Category;
use App\Services\CartService;

state([
    'search' => '',
    'selectedCategory' => '',
])->url();

$products = computed(fn() => Product::query()
    ->with('category')
    ->where('stock', '>', 0)
    ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
    ->when($this->selectedCategory, fn($q) => $q->where('category_id', $this->selectedCategory))
    ->latest()
    ->get()
);

$categories = computed(fn() => Category::all());

$addToCart = function(int $productId, string $productName, ?string $productImage, CartService $cartService) {
    try {
        $cartService->add($productId, 1);
        $this->dispatch('cart-updated');
        $this->dispatch('cart-toast', name: $productName, image: $productImage ? asset('storage/' . $productImage) : '');
    } catch (\Exception $e) {
        session()->flash('error', $e->getMessage());
    }
};

?>

<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 rounded-xl text-sm font-medium border border-red-100 dark:border-red-900/30">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">

        <aside class="w-full lg:w-64 shrink-0">
            <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-gray-100 dark:border-zinc-700 p-5 sticky top-24">
                <h2 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Saring</h2>

                <div class="mb-5">
                    <input type="text" wire:model.live.debounce.300ms="search"
                           placeholder="Cari produk..."
                           class="w-full px-3 py-2.5 border border-gray-200 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-green-500/20 focus:border-green-500 text-sm bg-gray-50 dark:bg-zinc-800 text-gray-900 dark:text-white placeholder:text-gray-400 transition">
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-3">Kategori</span>
                    <div class="space-y-1">
                        <label class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm cursor-pointer transition
                            {{ $selectedCategory === '' ? 'bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 font-bold' : 'text-gray-600 dark:text-zinc-400 hover:bg-gray-50 dark:hover:bg-zinc-800' }}">
                            <input type="radio" wire:model.live="selectedCategory" value="" class="sr-only">
                            Semua Produk
                        </label>
                        @foreach($this->categories as $category)
                            <label class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm cursor-pointer transition
                                {{ (string) $selectedCategory === (string) $category->id ? 'bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 font-bold' : 'text-gray-600 dark:text-zinc-400 hover:bg-gray-50 dark:hover:bg-zinc-800' }}">
                                <input type="radio" wire:model.live="selectedCategory" value="{{ $category->id }}" class="sr-only">
                                {{ $category->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-black text-gray-900 dark:text-white">
                    Katalog Produk
                    <span class="text-sm font-normal text-gray-400 dark:text-zinc-500 ml-2">({{ $this->products->count() }})</span>
                </h1>
            </div>

            @if($this->products->isEmpty())
                <div class="bg-white dark:bg-zinc-900 rounded-2xl border dark:border-zinc-700 p-16 text-center">
                    <span class="text-5xl block mb-4">🔍</span>
                    <p class="text-gray-500 dark:text-zinc-400 font-medium">Produk tidak ditemukan.</p>
                    <p class="text-gray-400 dark:text-zinc-500 text-sm mt-1">Coba ubah kata kunci atau filter kategori.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($this->products as $product)
                        <div class="group bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-gray-100 dark:border-zinc-700 overflow-hidden hover:shadow-md hover:border-green-200 dark:hover:border-green-900/50 transition-all duration-200 flex flex-col">
                            <a href="/products/{{ $product->slug }}" wire:navigate class="block overflow-hidden">
                                @if($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                                         class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-52 bg-gray-50 dark:bg-zinc-800 flex items-center justify-center text-gray-300 dark:text-zinc-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </a>

                            <div class="p-4 flex-1 flex flex-col">
                                <span class="text-[11px] font-bold text-green-700 dark:text-green-400 uppercase tracking-wider">{{ $product->category->name }}</span>
                                <a href="/products/{{ $product->slug }}" wire:navigate
                                   class="text-sm font-bold text-gray-900 dark:text-white mt-1 line-clamp-2 leading-snug hover:text-green-700 dark:hover:text-green-400 transition">
                                    {{ $product->name }}
                                </a>
                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-400 dark:text-zinc-500">
                                    @if($product->category->slug === 'hewan-ternak')
                                        <span>{{ $product->weight }} Kg</span>
                                    @endif
                                    <span>Stok {{ $product->stock }}</span>
                                </div>

                                <div class="mt-auto pt-3 flex items-center justify-between gap-2">
                                    <span class="text-base font-black text-gray-900 dark:text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>

                                    @if($product->stock > 0)
                                        <button wire:click="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->image_path }}')"
                                                class="shrink-0 p-2 bg-green-600 hover:bg-green-700 active:scale-95 text-white rounded-xl shadow-sm transition-all flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                                            </svg>
                                        </button>
                                    @else
                                        <span class="shrink-0 px-3 py-1.5 bg-gray-100 dark:bg-zinc-800 text-gray-400 dark:text-zinc-500 text-xs font-bold rounded-lg">Habis</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>

    </div>
</div>
