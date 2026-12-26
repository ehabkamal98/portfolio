<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        URL::forceHttps($this->app->isProduction());

        RateLimiter::for('contact', fn (Request $request) => Limit::perMinutes(10, 5)->by((string) $request->ip())
            ->response(fn () => redirect()->to(route('home').'#contact')->withInput()
                ->withErrors(['body' => 'Too many messages in a short time. Please wait a few minutes, or use WhatsApp.'])));
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by((string) $request->ip()));
    }
}
