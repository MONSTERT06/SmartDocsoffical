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
       // Chia sẻ danh mục đến tất cả các view có chứa partials hoặc components header
    view()->composer(['components.header', 'partials.hero'], function ($view) {
        $view->with('categories', \App\Models\Category::all());
    });
    }
}
