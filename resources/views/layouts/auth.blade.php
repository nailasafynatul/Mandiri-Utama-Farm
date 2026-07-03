<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Mandiri Utama Farm - Akses Portal' }}</title>

        <!-- Kunci Sinkronisasi Aset Agar Kebal wire:navigate -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @livewireStyles
    </head>
    <body class="min-h-screen bg-gray-50 antialiased text-gray-900 font-sans flex flex-col justify-center items-center">

        <!-- Wadah Konten Utama Tanpa Embel-Embel Logo Laravel -->
        <main class="w-full">
            {{ $slot }}
        </main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @stack('scripts')
        
        @livewireScripts
        @fluxScripts
    </body>
</html>