<?php

namespace App\Providers;

use App\Jobs\Ultimo\PushLeadToUltimo;
use App\Jobs\Ultimo\SyncApplicationToUltimo;
use App\MyCRM\Listeners\CreateEngagementForApplication;
use App\Nodifi\Salesforce\Salesforce;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Omniphx\Forrest\Client;

class SalesforceServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->singleton('salesforce', fn () => new Salesforce);

        $this->app->bind('forrest.levin', function (Application $app) {
            /** @var \Omniphx\Forrest\Client */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.credentials'));
            $forrest->authenticate(null);

            return $forrest;
        });

        $this->app->bind('forrest.ultimo', function (Application $app) {
            /** @var \Omniphx\Forrest\Client */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.ultimo_credentials'));
            $forrest->authenticate(null);

            return $forrest;
        });

        $this->contextuallyBindForrest();
    }

    private function contextuallyBindForrest(): void
    {
        foreach ([
            SyncApplicationToUltimo::class => 'forrest.ultimo',
            PushLeadToUltimo::class => 'forrest.ultimo',
            CreateEngagementForApplication::class => 'forrest.levin',
        ] as $concrete => $binding) {
            $this->app->when($concrete)
                ->needs(Client::class)
                ->give($binding);
        }
    }
}
