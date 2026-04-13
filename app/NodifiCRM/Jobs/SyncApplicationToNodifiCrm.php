<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\OpportunityData;
use App\NodifiCRM\Data\ReferredByData;
use App\Salesforce\SalesforceApi;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use RuntimeException;

#[Queue('nodificrm')]
class SyncApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public Application $application) {}

    public function handle(SalesforceApi $salesforce): void
    {
        if (! $this->application->group?->usesNodifiCrm()) {
            return;
        }

        $opportunities = collect(data_get(
            $salesforce->executeQueryRaw(sprintf("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '%s'", $this->application->id)),
            'records'
        ));

        match (true) {
            $opportunities->isEmpty() => Log::info("No opportunities with an application id ({$this->application->id}) could be found."),
            $opportunities->count() > 2 => throw new RuntimeException("More than 2 opportunities with an application id ({$this->application->id}) were found."),
            default => $this->syncOpportunities($salesforce, $opportunities),
        };
    }

    private function syncOpportunities(SalesforceApi $salesforce, Collection $opportunities): void
    {
        $opportunities->each(fn (array $opportunity) => $salesforce->updateRecord('Opportunity', $opportunity['Id'], match (true) {
            filled($referrerGroup = $this->application->referredBy?->defaultGroup) && $opportunity['BrokerGroupID__c'] === $referrerGroup->id => ReferredByData::fromApplication($this->application)->toArray(),
            default => OpportunityData::fromApplication($this->application)->toArray(),
        }));

        Log::info('Opportunities synced to NodifiCrm', [
            'opportunities' => $opportunities->pluck('Id'),
            'application_id' => $this->application->id,
            'loan_id' => $this->application->loan?->id,
        ]);
    }
}
