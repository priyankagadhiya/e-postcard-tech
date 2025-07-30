<?php

namespace App\Providers;

use App\Models\Postcard;
use Illuminate\Support\Facades\Route;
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
//        Route::bind('postcard', function ($value) {
//            return Postcard::where('id', $value)
//                ->orWhere('shared_link', $value)
//                ->firstOrFail();
//        });
    }
}
