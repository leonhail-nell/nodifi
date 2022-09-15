<?php

namespace App\Providers;

use App\Nodifi\Salesforce\Salesforce;
use Illuminate\Support\Facades\App;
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
