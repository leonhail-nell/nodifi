<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\TROGenerator;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class SyncTRODataToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        $troGenerator = new TROGenerator($salesforce);

        if (! $this->application->owner?->defaultGroup?->usesNodifiCrm()) {
            return;
        }

        if (is_null($this->application->loan)) {
            Log::warning('This application has no loan attached, it may be a Draft application and so may be an unexpanded.', [
                'application' => $this->application->id,
            ]);

            return;
        }

        $opportunityId = data_get($salesforce->query(sprintf("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '%s'", $this->application->id)), 'records.0.Id');

        if (is_null($opportunityId)) {
            Log::warning('This application has no related Opportunity.', [
                'application' => $this->application->id,
            ]);

            return;
        }

        try {
            Log::info('Syncing TRO to NodifiCrm', [
                'application_id' => $this->application->id,
                'loan_id' => $this->application->loan->id,
            ]);

            $salesforce->sobjects("TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/{$this->application->id}", [
                'method' => 'PATCH',
                'body' => $troGenerator->fromApplication($this->application),
            ]);
        } catch (Exception $e) {
            Log::error("Failed to upsert TRO object for Application {$this->application->id}: {$e->getMessage()}", $troGenerator->fromApplication($this->application));

            throw $e;
        }
    }
}
