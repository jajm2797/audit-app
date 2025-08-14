<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Availability\AvailabilityService;
use App\Services\Availability\DbAvailabilityService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(AvailabilityService::class, DbAvailabilityService::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
