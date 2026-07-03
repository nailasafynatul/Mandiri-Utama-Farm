<?php
use function Livewire\Volt\{state, on, computed};
use App\Services\CartService;

$cartCount = computed(function () {
    return count(app(CartService::class)->getCart());
});

on(['cart-updated' => function () {
    unset($this->cartCount);
}]);
?>
<span class="inline-flex items-center">
    @if($this->cartCount > 0)
        <span class="inline-flex items-center justify-center bg-green-600 text-white rounded-full h-5 min-w-[20px] px-1.5 text-[10px] font-bold ml-1 transition-all">
            {{ $this->cartCount }}
        </span>
    @endif
</span>
