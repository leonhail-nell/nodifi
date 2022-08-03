<?php

namespace App\Http\Helpers\SalesforceApi;

use App\Http\Helpers\SalesforceApi\Davispeixoto\ForceDotComToolkitForPhp\SforceEnterpriseClient as Client;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

/**
 * Class SalesforceServiceProvider.
 */
class SalesforceServiceProvider extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = true;

    /**
     * @var
     */
    protected $sfh;

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('salesforce', function ($app) {
        
            $sf = App::make(Salesforce::class, [ 'sfh' =>  App::make(Client::class) ]);
            $sf->connect($app['config']->get('salesforce'));

            return $sf;
        
        });
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return ['salesforce', 'App\Http\Helpers\SalesforceApi\Salesforce'];
    }
}
