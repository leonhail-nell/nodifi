<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\ReferredByData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

final class SyncReferredByApplication extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->referredBy?->defaultGroup?->usesNodifiCrm()) {
            Log::info('Referrer does not use NodifiCRM, skipping sync');

            return;
        }

        if (! $this->application->isCoPilot()) {
            Log::info('Only a Co-Pilot can be synced to NodifiCRM, skipping sync');

            return;
        }

        $opportunityId = data_get($salesforce->sobjects("Opportunity/NodifiApplicationExternalID__c/{$this->application->id}"), 'Id');

        if (is_null($opportunityId)) {
            Log::info('Existing referrer opportunity not found', ['application' => $this->application->id]);

            return;
        }

        $salesforce->sobjects("Opportunity/{$opportunityId}", [
            'method' => 'PATCH',
            'body' => $referrerData = ReferredByData::fromApplication($this->application)->toArray(),
        ]);
        Log::info('Updated existing referrer opportunity', ['data' => $referrerData]);
    }
}
