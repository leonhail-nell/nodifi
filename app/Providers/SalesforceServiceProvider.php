<?php

namespace App\Providers;

use App\Console\Commands\SyncApplicationsToNodifiCRM;
use App\ExternalApi\Crm\Fetchers\NodifiCRMFetcher;
use App\NodifiCRM\Data\TROGenerator;
use App\NodifiCRM\Jobs;
use App\PositiveSalaryPackaging\Jobs\PushLeadToPSP;
use App\PositiveSalaryPackaging\Jobs\SyncIntroducer as PspSyncIntroducer;
use App\Salesforce\InstanceManager;
use App\Salesforce\SalesforceApi;
use Illuminate\Support\ServiceProvider;

class SalesforceServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $manager = $this->app->make(InstanceManager::class);

        $this->app->singleton(SalesforceApi::class, fn () => $manager->instance());
        $this->app->singleton('salesforce.nodificrm', fn () => $manager->instance('nodificrm'));
        $this->app->singleton('salesforce.psp', fn () => $manager->instance('psp'));

        $this->contextuallyBindSalesforce();
    }

    private function contextuallyBindSalesforce(): void
    {
        foreach ([
            'nodificrm' => [
                Jobs\SyncApplicationToNodifiCrm::class,
                Jobs\PushApplicationToNodifiCrm::class,
                Jobs\PushLeadToNodifiCrm::class,
                Jobs\PushAttributionToNodifiCRM::class,
                Jobs\SyncIntroducerFromSalesforce::class,
                Jobs\SyncTRODataToNodifiCrm::class,
                TROGenerator::class,
                SyncApplicationsToNodifiCRM::class,
                Jobs\SyncApplicationEntities::class,
                Jobs\SyncApplicationIndividuals::class,
                Jobs\SyncNoteToNodifiCrm::class,
                Jobs\SyncPrivateIntroducer::class,
                Jobs\SyncReferredByApplication::class,
                Jobs\SyncUserStatusToNodifiCRM::class,
                Jobs\SyncIntroducerFromSalesforce::class,
                NodifiCRMFetcher::class,
            ],

            'psp' => [
                PushLeadToPSP::class,
                PspSyncIntroducer::class,
            ],
        ] as $instance => $bindings) {
            foreach ($bindings as $concrete) {
                $this->app->when($concrete)
                    ->needs(SalesforceApi::class)
                    ->give("salesforce.{$instance}");
            }
        }
    }
}
