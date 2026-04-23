<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Services\ThemeResolverService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ThemeResolverService::class, function ($app) {
            return new ThemeResolverService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $themeResolver = app(ThemeResolverService::class);
            $currentTheme = $themeResolver->resolveForUser(Auth::user());
            $view->with('currentTheme', $currentTheme);
        });
    }
}
