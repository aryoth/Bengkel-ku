<?php

namespace App\Providers;

use App\Models\WorkOrderPart;
use App\Observers\WorkOrderPartObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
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
        // Force HTTPS URLs on production environment
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Prevent lazy loading & silent discarding in local/testing
        Model::shouldBeStrict(! $this->app->isProduction());

        WorkOrderPart::observe(WorkOrderPartObserver::class);
    }
}
