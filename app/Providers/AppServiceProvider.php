<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        //
        // Pagination အတွက် Bootstrap 5 ကို သုံးမည်ဟု သတ်မှတ်ခြင်း
        Paginator::useBootstrapFive();
    }
}
