<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\OpportunityData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use Omniphx\Forrest\Exceptions\SalesforceException;

class SyncApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group?->usesNodifiCrm()) {
            return;
        }

        try {
            $opportunityId = data_get($salesforce->sobjects("Opportunity/NodifiApplicationExternalID__c/{$this->application->id}"), 'Id');
        } catch (SalesforceException $salesforceException) {
            $salesforceException->getCode() === Response::HTTP_NOT_FOUND
                ? $opportunityId = null
                : throw $salesforceException;
        }

        if (! $opportunityId) {
            Log::info("Opportunity for {$this->application->id} not found.");

            return;
        }

        Log::info('Syncing Application to NodifiCrm', [
            'application_id' => $this->application->id,
            'loan_id' => $this->application->loan?->id,
        ]);

        $salesforce->sobjects("Opportunity/{$opportunityId}", [
            'method' => 'PATCH',
            'body' => OpportunityData::fromApplication($this->application)->toArray(),
        ]);
    }
}
