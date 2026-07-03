<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use App\Models\Order;
use App\Observers\OrderObserver;
use Illuminate\Support\Facades\Http;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\Filament\Auth\Http\Responses\Contracts\LogoutResponse::class, function () {
            return new class implements \Filament\Auth\Http\Responses\Contracts\LogoutResponse {
                public function toResponse($request)
                {
                    return redirect('/');
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set locale ke Bahasa Indonesia untuk seluruh panel admin
        \Illuminate\Support\Facades\App::setLocale('id');

        Order::observe(OrderObserver::class);

        // 2. 💡 SOLUSI UTAMA: Mengatur macro HTTP global agar kebal terhadap masalah SSL Mac
        Http::macro('komerce', function () {
    return Http::withHeaders([
        'key'    => config('rajaongkir.api_key'), // ← ganti X-Token → key
        'Accept' => 'application/json',
    ])->withoutVerifying();
});
    }
    

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
