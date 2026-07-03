<?php

namespace App\Http\Middleware;

use Filament\Http\Middleware\Authenticate as FilamentAuthenticate;

/**
 * Override middleware Authenticate milik Filament.
 * Tujuan: saat unauthenticatedx, redirect ke /login utama (bukan /admin/login).
 */
class FilamentAuthMiddleware extends FilamentAuthenticate
{
    protected function redirectTo($request): ?string
    {
        // Selalu redirect ke route login utama Laravel/Fortify
        return route('login');
    }
}
