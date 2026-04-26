<?php

namespace App\Providers;

use App\Contracts\ComplaintServiceInterface;
use App\Contracts\DashboardServiceInterface;
use App\Contracts\PropertyServiceInterface;
use App\Services\ComplaintService;
use App\Services\DashboardService;
use App\Services\PropertyService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PropertyServiceInterface::class, PropertyService::class);
        $this->app->bind(ComplaintServiceInterface::class, ComplaintService::class);
        $this->app->bind(DashboardServiceInterface::class, DashboardService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
