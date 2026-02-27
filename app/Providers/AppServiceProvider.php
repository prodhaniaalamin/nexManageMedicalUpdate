<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\View\Composers\WebsiteSettingComposer;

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
        // Register view composer for website settings (only for frontend views)
        View::composer([
            'layouts.website',
            'home',
            'aboutme', 
            'portfolio',
            'service',
            'video',
            'testimonial',
            'pricing',
            'contact',
            'partials.*'
        ], WebsiteSettingComposer::class);
    }
}
