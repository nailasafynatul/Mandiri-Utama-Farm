<x-layouts::auth :title="__('Daftar - Mandiri Utama Farm')">
 
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">
 
        <!-- ========================================================= -->
        <!-- 1. HEADER BRAND                                            -->
        <!-- ========================================================= -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-8">
            <a href="/" class="inline-flex flex-col items-center gap-2">
                <img
                    src="{{ asset('img/logo.jpg') }}"
                    alt="Logo Mandiri Utama Farm"
                    class="h-16 w-auto object-contain"
                />
                <span class="text-lg font-black tracking-tight text-gray-900">
                    <span class="text-green-700">MANDIRI UTAMA</span> FARM
                </span>
            </a>
            <p class="mt-3 text-sm text-gray-500">
                Buat akun baru untuk mulai berbelanja.
            </p>
        </div>
 
        <!-- ========================================================= -->
        <!-- 2. KARTU FORM REGISTER                                     -->
        <!-- ========================================================= -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-8 py-10">
 
                <!-- Notifikasi Status Sesi -->
                <x-auth-session-status class="mb-4 text-center text-sm text-green-700" :status="session('status')" />
 
                <!-- Form Register -->
                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf
 
                    <!-- Kolom Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('name') border-red-400 @enderror"
                        />
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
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
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('email') border-red-400 @enderror"
                        />
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
                    <!-- Kolom Nomor Telepon -->
                    <div>
                        <label for="no_telepon" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                            Nomor Telepon
                        </label>
                        <input
                            id="no_telepon"
                            name="no_telepon"
                            type="text"
                            value="{{ old('no_telepon') }}"
                            required
                            autocomplete="tel"
                            placeholder="0812xxxxxx"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('no_telepon') border-red-400 @enderror"
                        />
                        @error('no_telepon')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
                    <!-- Kolom Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Buat password"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('password') border-red-400 @enderror"
                        />
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
                    <!-- Kolom Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                            Konfirmasi Password
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('password_confirmation') border-red-400 @enderror"
                        />
                        @error('password_confirmation')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
 
                    <!-- Tombol Submit -->
                    <button
                        type="submit"
                        data-test="register-user-button"
                        class="w-full rounded-xl bg-green-700 px-4 py-2.5 text-sm font-bold text-white tracking-wide transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500/50"
                    >
                        Buat Akun
                    </button>
                </form>
 
                <!-- Link ke Halaman Login -->
                <p class="mt-6 text-center text-sm text-gray-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" wire:navigate class="font-semibold text-green-700 hover:underline">
                        Masuk di sini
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