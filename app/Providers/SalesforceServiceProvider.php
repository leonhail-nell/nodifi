<?php

namespace App\Providers;

use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\Subscription\Actions\SendSubscriptionToLevin;
use App\Nodifi\Salesforce\Salesforce;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncIntroducer;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Omniphx\Forrest\Client;
use Omniphx\Forrest\Exceptions\MissingTokenException;

class SalesforceServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->singleton('salesforce', fn () => new Salesforce());

        $this->app->bind('forrest.levin', function (Application $app) {
            config()->set('forrest.storage.path', 'forrest_levin_');

            /** @var \Omniphx\Forrest\Client $forrest */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.credentials'));

            try {
                $forrest->getToken();
            } catch (MissingTokenException) {
                $forrest->authenticate(null);
            }

            return $forrest;
        });

        $this->app->bind('forrest.nodificrm', function (Application $app) {
            config()->set('forrest.storage.path', 'forrest_nodificrm_');

            /** @var \Omniphx\Forrest\Client $forrest */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.nodificrm_credentials'));

            try {
                $forrest->getToken();
            } catch (MissingTokenException) {
                $forrest->authenticate(null);
            }

            return $forrest;
        });

        $this->contextuallyBindForrest();
    }

    private function contextuallyBindForrest(): void
    {
        foreach ([
            SyncApplicationToNodifiCrm::class => 'forrest.nodificrm',
            PushLeadToNodifiCrm::class => 'forrest.nodificrm',
            CreateEngagementForApplication::class => 'forrest.levin',
            SyncIntroducer::class => 'forrest.nodificrm',
            SendSubscriptionToLevin::class => 'forrest.levin',
            SyncTRODataToNodifiCrm::class => 'forrest.nodificrm',
        ] as $concrete => $binding) {
            $this->app->when($concrete)
                ->needs(Client::class)
                ->give($binding);
        }
    }
}
