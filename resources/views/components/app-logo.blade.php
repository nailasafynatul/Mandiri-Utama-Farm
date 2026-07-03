@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand href="/" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-white">
            <img src="{{ asset('img/logo.png') }}" alt="Mandiri Utama Farm" class="size-8 object-contain" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand href="/" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-white">
            <img src="{{ asset('img/logo.png') }}" alt="Mandiri Utama Farm" class="size-8 object-contain" />
        </x-slot>
    </flux:brand>
@endif
