
<x-layouts::auth :title="__('Masuk - Mandiri Utama Farm')">
 
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">

        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-8">
            <a href="/" class="inline-flex flex-col items-center gap-2">
                <img
                    src="{{ asset('img/logo.jpg') }}"
                    alt="Logo Mandiri Utama Farm"
                    class="h-16 w-auto object-contain"
                />
                <span class="text-lg font-black tracking-tight text-gray-900">
                    <span class="text-green-700">MANDIRI UTAMA FARM</span> 
                </span>
            </a>
            <p class="mt-3 text-sm text-gray-500">
                Selamat datang kembali! Silakan masuk ke akun Anda.
            </p>
        </div>
 
        <!-- ========================================================= -->
        <!-- 2. KARTU FORM LOGIN                                        -->
        <!-- ========================================================= -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-8 py-10">
 
                <!-- Notifikasi Status Sesi -->
                <x-auth-session-status class="mb-4 text-center text-sm text-green-700" :status="session('status')" />
 
                <!-- Tombol Login Google -->
                <a
                    href="{{ route('auth.google') }}"
                    class="flex w-full items-center justify-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 hover:border-gray-300"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21.35,11.1H12v2.7h5.38c-0.24,1.28-0.96,2.37-2.04,3.1v2.6h3.3c1.93-1.78,3.04-4.4,3.04-7.4c0-0.64-0.06-1.26-0.17-1.8Z" fill="#4285f4"/>
                        <path d="M12,20.6c2.43,0,4.47-0.8,5.96-2.2l-3.3-2.6c-0.9,0.6-2.07,0.98-3.36,0.98-2.35,0-4.34-1.58-5.05-3.71H2.84v2.7c1.48,2.94,4.53,4.93,8.06,4.93Z" fill="#34a853"/>
                        <path d="M6.95,13.07c-0.18-0.54-0.28-1.11-0.28-1.7c0-0.59,0.1-1.16,0.28-1.7V6.97H2.84c-0.6,1.21-0.94,2.57-0.94,4c0,1.43,0.34,2.79,0.94,4l4.11-3.23Z" fill="#fbbc05"/>
                        <path d="M12,6.4c1.32,0,2.5,0.45,3.44,1.35l2.58-2.58C16.46,3.69,14.42,3,12,3C8.47,3,5.42,4.99,3.94,7.93l4.11,3.23c0.71-2.13,2.7-3.71,5.05-3.71Z" fill="#ea4335"/>
                    </svg>
                    Masuk dengan Google
                </a>
 
                <!-- Garis Pemisah -->
                <div class="my-6 flex items-center gap-3">
                    <div class="h-px flex-1 bg-gray-200"></div>
                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">atau masuk dengan email</span>
                    <div class="h-px flex-1 bg-gray-200"></div>
                </div>
 
                <!-- Form Login Email -->
                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
 
                    <!-- Kolom Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('email') border-red-400 @enderror"
                        />
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
                    <!-- Kolom Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-600">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-medium text-green-700 hover:underline">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Password"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('password') border-red-400 @enderror"
                        />
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
                    <!-- Ingat Saya -->
                    <div class="flex items-center gap-2">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            {{ old('remember') ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500"
                        />
                        <label for="remember" class="text-sm text-gray-600">
                            Ingat saya
                        </label>
                    </div>
 
                    <!-- Tombol Submit -->
                    <button
                        type="submit"
                        data-test="login-button"
                        class="w-full rounded-xl bg-green-700 px-4 py-2.5 text-sm font-bold text-white tracking-wide transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500/50"
                    >
                        Masuk
                    </button>
                </form>
 
                <!-- Link ke Halaman Register -->
                <p class="mt-6 text-center text-sm text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" wire:navigate class="font-semibold text-green-700 hover:underline">
                        Daftar sekarang
                    </a>
                </p>
 
            </div>
        </div>
 
        <!-- ========================================================= -->
        <!-- 3. LINK KEMBALI KE BERANDA                                 -->
        <!-- ========================================================= -->
        <div class="mt-6 text-center">
            <a href="/" wire:navigate class="text-xs text-gray-400 hover:text-gray-600 transition">
                ← Kembali ke Beranda
            </a>
        </div>
 
    </div>
 
</x-layouts::auth>