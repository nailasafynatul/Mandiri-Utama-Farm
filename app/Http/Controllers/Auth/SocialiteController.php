<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /**
     * Mengalihkan pengguna ke halaman login Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menangani data callback dari Google setelah otentikasi sukses
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari apakah user ini sudah pernah login/terdaftar sebelumnya dengan Google ID tersebut
            $user = User::where('social_id', $googleUser->id)
                ->where('social_type', 'google')
                ->first();

            if ($user) {
                // Jika user ditemukan, langsung login-kan ke sistem
                Auth::login($user);
            } else {
                // Jika belum terdaftar, periksa apakah email Google tersebut sudah ada di tabel users
                $existingUser = User::where('email', $googleUser->email)->first();

                if ($existingUser) {
                    // Update data user yang ada dengan Google ID baru untuk sinkronisasi login mendatang
                    $existingUser->update([
                        'social_id' => $googleUser->id,
                        'social_type' => 'google',
                    ]);
                    Auth::login($existingUser);
                } else {
                    // Jika email benar-benar baru, buat user baru di database dengan role default 'customer'
                    $newUser = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'social_id' => $googleUser->id,
                        'social_type' => 'google',
                        'role' => 'customer',
                        // Password dibuat acak dan aman karena otentikasi ditangani penuh oleh Google
                        'password' => Hash::make(Str::random(24)),
                    ]);

                    Auth::login($newUser);

                    $user = Auth::user();

                    return $user->role === 'admin'
                        ? redirect('/admin')
                        : redirect()->route('home');
                }
            }

            // Redirect ke halaman beranda atau katalog setelah berhasil login
            $user = Auth::user();

            return $user->role === 'admin'
                ? redirect('/admin')
                : redirect()->route('home');

        } catch (\Exception $e) {
            // Jika terjadi kegagalan atau pembatalan dari sisi user, kembalikan ke halaman login dengan pesan error
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal melakukan login menggunakan Google. Silakan coba kembali.',
            ]);
        }
    }
}
