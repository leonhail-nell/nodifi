<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use App\Nodifi\Salesforce\Salesforce;

class SalesforceServiceProvider extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     */
    protected bool $defer = true;

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->singleton('salesforce', function ($app) {
            $sf = App::make(Salesforce::class);
            return $sf;
        });
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return ['salesforce', 'App\Nodifi\Salesforce\Salesforce'];
    }
}
