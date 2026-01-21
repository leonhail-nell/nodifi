<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\ReferredByData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\SalesforceApi;

final class SyncReferredByApplication extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(SalesforceApi $salesforce): void
    {
        if (! $this->application->referredBy?->defaultGroup?->usesNodifiCrm()) {
            Log::info('Referrer does not use NodifiCRM, skipping sync');

            return;
        }

        if (! $this->application->isCoPilot()) {
            Log::info('Only a Co-Pilot can be synced to NodifiCRM, skipping sync');

            return;
        }

        $opportunity = $salesforce->findRecord(
            'Opportunity',
            ['NodifiApplicationExternalID__c' => (string) $this->application->id],
            ['Id']
        );

        if (empty($opportunity) || ! array_key_exists('Id', $opportunity)) {
            Log::info('Existing referrer opportunity not found', ['application' => $this->application->id, 'opportunity' => $opportunity]);

            return;
        }

        $referrerData = ReferredByData::fromApplication($this->application)->toArray();
        $salesforce->updateRecord('Opportunity', $opportunity['Id'], $referrerData);

        Log::info('Updated existing referrer opportunity', ['data' => $referrerData]);
    }
}
