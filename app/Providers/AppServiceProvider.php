<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;
use App\Models\Category;
use App\Support\PortfolioProfile;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        if (config('app.env') === 'production' || env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        // View Composer para inyectar $categories y $profile en las vistas públicas sin consultas redundantes
        View::composer(['layout', 'portafolio', 'welcome', 'posts.*', 'partials.*'], function ($view) {
            $categories = cache()->remember('nav_categories', 3600, function () {
                return Category::all();
            });
            $view->with('categories', $categories);
            $view->with('profile', PortfolioProfile::data());
        });
    }
}
