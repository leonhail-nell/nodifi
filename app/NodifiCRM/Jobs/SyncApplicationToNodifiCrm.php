<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\OpportunityData;
use App\NodifiCRM\Data\ReferredByData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class SyncApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group?->usesNodifiCrm()) {
            return;
        }

        $opportunities = collect(data_get(
            $salesforce->query(sprintf("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '%s'", $this->application->id)),
            'records'
        ));

        match (true) {
            $opportunities->isEmpty() => Log::info("No opportunities with an application id ({$this->application->id}) could be found."),
            $opportunities->count() > 2 => throw new RuntimeException("More than 2 opportunities with an application id ({$this->application->id}) were found."),
            default => $this->syncOpportunities($salesforce, $opportunities),
        };
    }

    private function syncOpportunities(Client $salesforce, Collection $opportunities): void
    {
        $opportunities->each(fn (array $opportunity) => $salesforce->sobjects("Opportunity/{$opportunity['Id']}", [
            'method' => 'PATCH',
            'body' => match (true) {
                filled($referrerGroup = $this->application->referredBy?->defaultGroup) && $opportunity['BrokerGroupID__c'] === $referrerGroup->id => ReferredByData::fromApplication($this->application)->toArray(),
                default => OpportunityData::fromApplication($this->application)->toArray(),
            },
        ]));

        Log::info('Opportunities synced to NodifiCrm', [
            'opportunities' => $opportunities->pluck('Id'),
            'application_id' => $this->application->id,
            'loan_id' => $this->application->loan?->id,
        ]);
    }
}
