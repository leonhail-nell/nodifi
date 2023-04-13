<?php

namespace App\Providers;

use App\Nodifi\Salesforce\Salesforce;
use Illuminate\Support\ServiceProvider;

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
        $this->app->singleton('salesforce', fn () => new Salesforce);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return ['salesforce', Salesforce::class];
    }
}
