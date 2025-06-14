<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Schema;

class AppServiceProvider extends ServiceProvider {

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot() {
        Schema::defaultStringLength(191);
        View::addNamespace('dashboard', resource_path('views/dashboard'));
        // Validator::extend('recaptcha', 'App\\Validators\\ReCaptcha@validate');
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }
    }

}
