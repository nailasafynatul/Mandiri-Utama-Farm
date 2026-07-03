<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
 
        <title>{{ $title ?? 'Mandiri Utama Farm - Beranda' }}</title>
 
        <!-- Memuat Aset CSS & JS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-white antialiased flex flex-col justify-between">
 
        @if(request()->is('/') || request()->is('catalog*') || request()->is('cart') || request()->is('products/*') || request()->is('orders*') || request()->is('checkout*') || request()->is('tentang') || request()->is('bantuan'))
 
            <!-- ========================================================= -->
            <!-- 1. NAVBAR UTAMA CUSTOMER                                   -->
            <!-- ========================================================= -->
            <nav class="sticky top-0 z-50 border-b border-gray-100 bg-white py-2 shadow-sm">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-center justify-between">
 
                    <!-- Logo & Nama Brand -->
                    <a href="/" class="flex items-center gap-3" wire:navigate>
                        <img
                            src="{{ asset('img/logo.jpg') }}"
                            alt="Logo Mandiri Utama Farm"
                            class="h-14 w-auto object-contain"
                        />
                        <span class="hidden text-lg font-black tracking-tight text-gray-900 sm:inline">
                            <span class="text-green-700">MANDIRI UTAMA FARM</span> 
                        </span>
                    </a>
 
                    <!-- Menu Navigasi Tengah -->
                    <div class="hidden items-center space-x-6 text-xs font-bold uppercase tracking-wider text-gray-600 md:flex">
                        <a href="/"
                            wire:navigate
                            class="{{ request()->is('/') ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'transition hover:text-green-700' }}"
                        >HOME</a>
                        <a href="/catalog?category=ternak"
                            wire:navigate
                            class="{{ request()->is('catalog*') && request()->get('category') === 'ternak' ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'transition hover:text-green-700' }}"
                        >TERNAK</a>
                        <a href="/catalog?category=produk"
                            wire:navigate
                            class="{{ request()->is('catalog*') && request()->get('category') === 'produk' ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'transition hover:text-green-700' }}"
                        >PRODUK</a>
                        <a href="/cart"
                            wire:navigate
                            class="{{ request()->is('cart') ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'transition hover:text-green-700' }} flex items-center"
                        >KERANJANG <livewire:components.cart-badge /></a>
                        @auth
                            <a href="/orders"
                                wire:navigate
                                class="{{ request()->is('orders*') ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'transition hover:text-green-700' }}"
                            >PESANAN</a>
                        @endauth
                    </div>
 
                    <!-- Menu Kanan: Informasi & Akun -->
                    <div class="flex items-center space-x-4 text-xs font-semibold text-gray-600">
                        <a href="{{ route('tentang') }}"
                            wire:navigate
                            class="{{ request()->is('tentang') ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'hidden hover:text-gray-900 sm:inline transition hover:text-green-700' }}">Tentang</a>
                        <a href="{{ route('bantuan') }}"
                            wire:navigate
                            class="{{ request()->is('bantuan') ? 'border-b-2 border-green-700 pb-1 text-green-700' : 'flex items-center gap-1 hover:text-gray-900 transition hover:text-green-700' }}">Bantuan</a>
 
                        @auth
                            <!-- Tampilan Akun: Sesi Login Aktif -->
                            <div class="flex items-center gap-3 border-l border-gray-200 pl-4">
                                @if(auth()->user()->role === 'admin')
                                    <a href="/admin" class="rounded bg-gray-900 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white">
                                        Panel Admin
                                    </a>
                                @endif
                                <span class="font-bold text-gray-800">
                                    {{ Str::before(auth()->user()->name, ' ') }}
                                </span>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="cursor-pointer font-bold text-red-500 hover:text-red-700">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Tampilan Akun: Sesi Tamu (Belum Login) -->
                            <a href="{{ route('login') }}" wire:navigate class="flex items-center gap-1 border-l border-gray-200 pl-4 hover:text-gray-900">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <div class="text-left leading-tight">
                                    <span class="block text-[10px] font-normal text-gray-400">Halo, Sign in</span>
                                    <span class="block text-[11px] font-bold text-gray-900">My Account</span>
                                </div>
                            </a>
                        @endauth
                    </div>
 
                </div>
            </nav>
 
            <!-- Konten Utama Halaman Publik -->
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <div x-data="cartToast" x-show="show" x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-x-full opacity-0"
                 x-transition:enter-end="translate-x-0 opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-x-0 opacity-100"
                 x-transition:leave-end="translate-x-full opacity-0"
                 @cart-toast.window="open($event.detail.name, $event.detail.image)"
                 style="display: none;"
                 class="fixed bottom-6 right-6 z-50 max-w-sm bg-white dark:bg-zinc-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-zinc-700 overflow-hidden">
                <div class="flex items-center gap-3 p-4">
                    <img x-show="image" :src="image" alt="" class="w-12 h-12 object-cover rounded-xl border">
                    <div x-show="!image" class="w-12 h-12 bg-green-100 dark:bg-green-900/50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-green-700 dark:text-green-400 uppercase tracking-wider">Ditambahkan ke Keranjang</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate" x-text="name"></p>
                    </div>
                </div>
                <div class="h-1 bg-green-500" x-ref="bar" :style="{ width: '100%' }"></div>
            </div>

            <script>
                document.addEventListener('alpine:init', () => {
                    Alpine.data('cartToast', () => ({
                        show: false,
                        name: '',
                        image: '',
                        timer: null,
                        open(name, image) {
                            clearTimeout(this.timer);
                            this.name = name;
                            this.image = image || '';
                            this.show = true;
                            if (this.$refs.bar) {
                                this.$refs.bar.style.transition = 'none';
                                this.$refs.bar.style.width = '100%';
                                requestAnimationFrame(() => {
                                    this.$refs.bar.style.transition = 'width 3s linear';
                                    this.$refs.bar.style.width = '0%';
                                });
                            }
                            this.timer = setTimeout(() => { this.show = false; }, 3500);
                        }
                    }));
                });
            </script>
 
            <!-- ========================================================= -->
            <!-- 2. FOOTER HALAMAN PUBLIK                                   -->
            <!-- ========================================================= -->
            <footer class="mt-12 border-t border-gray-800 bg-gray-900 py-10 text-xs text-gray-400">
                <div class="mx-auto max-w-7xl px-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-left mb-2">
                        <div>
                            <h4 class="text-white font-bold text-sm mb-3">Mandiri Utama Farm</h4>
                            <p class="leading-relaxed">Penyedia Hewan Ternak Sehat & Produk Susu Olahan Murni Manutama Milk.</p>
                            <div class=" border-gray-800 pt-4 text-left">
                        <p>&copy; {{ date('Y') }} Mandiri Utama Farm.</p>
                    </div>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-sm mb-2">Halaman</h4>
                            <ul class="space-y-2">
                                <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                                <li><a href="{{ route('catalog') }}" class="hover:text-white transition">Katalog Produk</a></li>
                                <li><a href="{{ route('tentang') }}" class="hover:text-white transition">Tentang</a></li>
                                <li><a href="{{ route('bantuan') }}" class="hover:text-white transition">Bantuan</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-sm mb-3">Kontak</h4>
                            <ul class="space-y-2">
                                <li>📍 Jl. H. Amin I No.90, Lenteng Agung, Jagakarsa, Jakarta Selatan 12610</li>
                                <li>📞 +62 8567288694</li>
                                <li>
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                        <a href="https://instagram.com/mandiriutamafarm" target="_blank" rel="noopener"
                                           class="hover:text-white transition">@mandiriutamafarm</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
 
        @else
 
            <!-- ========================================================= -->
            <!-- 3. SIDEBAR INTERNAL UNTUK HALAMAN DASHBOARD / ADMIN        -->
            <!-- ========================================================= -->
            @include('layouts.app.sidebar')
            @include('layouts.app.header')
 
            <main class="p-6">
                {{ $slot }}
            </main>
 
        @endif
 
        @stack('scripts')
        @livewireScripts
        @fluxScripts
    </body>
</html>