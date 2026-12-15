<?php

namespace App\Providers;

use App\Services\SuggestionAccess;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        $root = rtrim((string) config('app.url'), '/');

        if ($root !== '') {
            URL::forceRootUrl($root);

            if (str_starts_with($root, 'https://')) {
                URL::forceScheme('https');
            }
        }

        View::composer('staff.*', function ($view) {
            $view->with('canReadSuggestions', app(SuggestionAccess::class)->allowed());
        });

        $bySession = fn (Request $request) => $request->session()->getId();
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(6)->by($bySession($request)));
        RateLimiter::for('lookup', fn (Request $request) => Limit::perMinute(20)->by($bySession($request)));
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(10)->by($bySession($request)));
    }
}
