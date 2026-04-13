<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\TROGenerator;
use App\Salesforce\SalesforceApi;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;

#[Queue('nodificrm')]
class SyncTRODataToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public Application $application) {}

    public function handle(SalesforceApi $salesforce): void
    {
        $troGenerator = new TROGenerator($salesforce);

        if (! $this->application->owner?->defaultGroup?->usesNodifiCrm()) {
            return;
        }

        if (! $this->application->owner->active ?: false) {
            return;
        }

        if (is_null($this->application->loan)) {
            Log::warning('This application has no loan attached, it may be a Draft application and so may be an unexpanded.', [
                'application' => $this->application->id,
            ]);

            return;
        }

        $opportunityId = data_get($salesforce->executeQueryRaw(sprintf("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '%s'", $this->application->id)), 'records.0.Id');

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

            // Upsert by external ID using custom request
            $data = $troGenerator->fromApplication($this->application);

            // Try to find existing record first
            $existingRecords = $salesforce->searchObjectWhereProperties(
                'TRO_Nodifi_Loan_and_Application__c',
                ['Source_Application_ID__c' => $this->application->id],
                ['Id']
            )['records'] ?? [];

            if (! empty($existingRecords)) {
                // Update existing record
                $salesforce->updateRecord(
                    'TRO_Nodifi_Loan_and_Application__c',
                    $existingRecords[0]['Id'],
                    $data
                );
            } else {
                // Create new record
                $data['Source_Application_ID__c'] = $this->application->id;
                $salesforce->createRecord('TRO_Nodifi_Loan_and_Application__c', $data);
            }
        } catch (Exception $e) {
            Log::error("Failed to upsert TRO object for Application {$this->application->id}: {$e->getMessage()}", $troGenerator->fromApplication($this->application));

            throw $e;
        }
    }
}
