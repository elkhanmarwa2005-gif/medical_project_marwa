<?php

namespace App\Providers;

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
        view()->composer('*', function ($view) {
            $locale = app()->getLocale();
            $path = base_path("lang/{$locale}.json");
            $translations = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
            $view->with('jsTranslations', $translations);
        });
    }
}
