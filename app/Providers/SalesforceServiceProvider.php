<?php

namespace App\Providers;

use App\Console\Commands\SyncApplicationsToNodifiCRM;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\Nodifi\Salesforce\Salesforce;
use App\NodifiCRM\Data\TROGenerator;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushAttributionToNodifiCRM;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\NodifiCRM\Jobs\SyncApplicationEntities;
use App\NodifiCRM\Jobs\SyncApplicationIndividuals;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncIntroducer as NodifiCRMSyncIntroducer;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\NodifiCRM\Jobs\SyncPrivateIntroducer;
use App\NodifiCRM\Jobs\SyncReferredByApplication;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\PositiveSalaryPackaging\Jobs\PushLeadToPSP;
use App\PositiveSalaryPackaging\Jobs\SyncIntroducer as PspSyncIntroducer;
use App\Salesforce\Enums\CacheKey;
use App\Webhooks\Jobs\DispatchFinancialLogWebhook;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\ServiceProvider;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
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

        $this->app->singleton(SalesforceApi::class, function (Application $app) {
            $salesforce = new SalesforceApi($app['config']->get('services.salesforce.url'));

            if ($token = $app['cache']->get(CacheKey::NodifiCrmAccessToken->value)) {
                $salesforce->setConnector(new SalesforceApiConnector());
                $salesforce->restoreAccessToken($token);
            } else {
                $app['cache']->put(CacheKey::NodifiCrmAccessToken->value, $salesforce->login(
                    username: $app['config']->get('services.salesforce.username'),
                    password: $app['config']->get('services.salesforce.password'),
                    consumerKey: $app['config']->get('services.salesforce.client_id'),
                    consumerSecret: $app['config']->get('services.salesforce.client_secret'),
                ), Date::now()->addMinutes(55));
            }

            return $salesforce;
        });
    }

    private function contextuallyBindForrest(): void
    {
        foreach ([
            SyncApplicationToNodifiCrm::class => 'forrest.nodificrm',
            PushApplicationToNodifiCrm::class => 'forrest.nodificrm',
            PushLeadToNodifiCrm::class => 'forrest.nodificrm',
            PushAttributionToNodifiCRM::class => 'forrest.nodificrm',
            CreateEngagementForApplication::class => 'forrest.levin',
            PushLeadToPSP::class => 'forrest.psp',
            NodifiCRMSyncIntroducer::class => 'forrest.nodificrm',
            PspSyncIntroducer::class => 'forrest.psp',
            SyncTRODataToNodifiCrm::class => 'forrest.nodificrm',
            TROGenerator::class => 'forrest.nodificrm',
            SyncApplicationsToNodifiCRM::class => 'forrest.nodificrm',
            SyncApplicationEntities::class => 'forrest.nodificrm',
            SyncApplicationIndividuals::class => 'forrest.nodificrm',
            SyncNoteToNodifiCrm::class => 'forrest.nodificrm',
            SyncPrivateIntroducer::class => 'forrest.nodificrm',
            SyncReferredByApplication::class => 'forrest.nodificrm',
            DispatchFinancialLogWebhook::class => 'forrest.nodificrm',
        ] as $concrete => $binding) {
            $this->app->when($concrete)
                ->needs(Client::class)
                ->give($binding);
        }
    }
}
