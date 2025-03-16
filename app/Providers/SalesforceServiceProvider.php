<?php

namespace App\Providers;

use App\Console\Commands\SyncApplicationsToNodifiCRM;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\MyCRM\Subscription\Actions\SendSubscriptionToLevin;
use App\Nodifi\Salesforce\Salesforce;
use App\NodifiCRM\Data\TROGenerator;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\NodifiCRM\Jobs\SyncApplicationEntities;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncIntroducer as NodifiCRMSyncIntroducer;
use App\NodifiCRM\Jobs\SyncPrivateIntroducer;
use App\NodifiCRM\Jobs\SyncReferredByApplication;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\PositiveSalaryPackaging\Jobs\PushLeadToPSP;
use App\PositiveSalaryPackaging\Jobs\SyncIntroducer as PspSyncIntroducer;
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
        $this->app->singleton('salesforce', fn () => new Salesforce());

        $this->app->bind('forrest.levin', function (Application $app) {
            /** @var \Omniphx\Forrest\Client $forrest */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.credentials'));
            $forrest->authenticate(null);

            return $forrest;
        });

        $this->app->bind('forrest.nodificrm', function (Application $app) {
            /** @var \Omniphx\Forrest\Client $forrest */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.nodificrm_credentials'));
            $forrest->authenticate(null);

            return $forrest;
        });

        $this->app->bind('forrest.psp', function (Application $app) {
            /** @var \Omniphx\Forrest\Client $forrest */
            $forrest = $app->make('forrest');
            $forrest->setCredentials($app['config']->get('forrest.psp_credentials'));
            $forrest->authenticate(null);

            return $forrest;
        });

        $this->contextuallyBindForrest();
    }

    private function contextuallyBindForrest(): void
    {
        foreach ([
            SyncApplicationToNodifiCrm::class => 'forrest.nodificrm',
            PushApplicationToNodifiCrm::class => 'forrest.nodificrm',
            PushLeadToNodifiCrm::class => 'forrest.nodificrm',
            CreateEngagementForApplication::class => 'forrest.levin',
            PushLeadToPSP::class => 'forrest.psp',
            NodifiCRMSyncIntroducer::class => 'forrest.nodificrm',
            SendSubscriptionToLevin::class => 'forrest.levin',
            PspSyncIntroducer::class => 'forrest.psp',
            SyncTRODataToNodifiCrm::class => 'forrest.nodificrm',
            TROGenerator::class => 'forrest.nodificrm',
            SyncApplicationsToNodifiCRM::class => 'forrest.nodificrm',
            SyncApplicationEntities::class => 'forrest.nodificrm',
            SyncPrivateIntroducer::class => 'forrest.nodificrm',
            SyncReferredByApplication::class => 'forrest.nodificrm',
        ] as $concrete => $binding) {
            $this->app->when($concrete)
                ->needs(Client::class)
                ->give($binding);
        }
    }
}
