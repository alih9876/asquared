<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PropertyFinderService;

class PropertyFinderServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(PropertyFinderService::class, function ($app) {
            return new PropertyFinderService();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}