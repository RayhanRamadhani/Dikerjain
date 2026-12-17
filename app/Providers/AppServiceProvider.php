<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('ai-prompt', function (Request $request): Limit {
            return Limit::perSecond(1, 5)
                ->by('user:'.($request->user()?->getAuthIdentifier() ?: $request->ip()))
                ->response(function (Request $request, array $headers) {
                    $seconds = max(1, (int) ($headers['Retry-After'] ?? 5));

                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('error', "Tunggu {$seconds} detik sebelum mengirim prompt lagi.");
                });
        });
    }
}
