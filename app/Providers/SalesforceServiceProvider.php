<?php

namespace App\Providers;

use App\Console\Commands\SyncApplicationsToNodifiCRM;
use App\ExternalApi\Individuals\Fetchers\NodifiCRMIndividualFetcher;
use App\NodifiCRM\Data\TROGenerator;
use App\NodifiCRM\Jobs\DeactivateUser;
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
use App\Salesforce\InstanceManager;
use Illuminate\Support\ServiceProvider;
use myoutdeskllc\SalesforcePhp\SalesforceApi;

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
                SyncApplicationToNodifiCrm::class,
                PushApplicationToNodifiCrm::class,
                PushLeadToNodifiCrm::class,
                PushAttributionToNodifiCRM::class,
                NodifiCRMSyncIntroducer::class,
                SyncTRODataToNodifiCrm::class,
                TROGenerator::class,
                SyncApplicationsToNodifiCRM::class,
                SyncApplicationEntities::class,
                SyncApplicationIndividuals::class,
                SyncNoteToNodifiCrm::class,
                SyncPrivateIntroducer::class,
                SyncReferredByApplication::class,
                DeactivateUser::class,
                NodifiCRMIndividualFetcher::class,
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
