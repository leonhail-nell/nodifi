<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\NodifiCRM\Data\CoPilot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use Omniphx\Forrest\Exceptions\SalesforceException;
use RuntimeException;

class PushApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(private Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group?->usesNodifiCrm()) {
            Log::info('Application Owner does not use NodifiCRM, skipping push');

            return;
        }

        // We prevent applications from being pushed to NodifiCRM if they are referred to an assister submission hub
        if (filled($this->application->referredTo) && $this->application->referredTo->trigger_assister_submission) {
            Log::info('Referred to is an assister submission hub (LEVIN), skipping NodifiCRM push');

            return;
        }

        // Only push an opportunity to NodifiCRM if it is a completed CoPilot form
        if (! ($this->application->lead?->form?->isAfxCoPilot() || $this->application->lead?->form?->isMyCrmCoPilot())) {
            return;
        }

        if (is_null($this->application->referredBy) || is_null($this->application->owner)) {
            Log::info('No introducer or owner found on application, skipping push due to missing data', [
                'application' => $this->application->id,
            ]);

            return;
        }

        $ownerId = data_get($salesforce->query(sprintf("SELECT Id FROM User WHERE NodifiUserId__c = '%s'", $this->application->owner->id)), 'records.0.Id');
        SyncIntroducer::dispatchSync($introducer = $this->application->referredBy, $this->application->owner);

        $introducerAccountId = data_get($salesforce->query(sprintf("SELECT Id FROM Account WHERE NodifiID__c = '%s' AND OwnerId = '%s'", $introducer->defaultGroup?->id ?? '', $ownerId)), 'records.0.Id');
        $introducerContactId = data_get($salesforce->query(sprintf("SELECT Id FROM Contact WHERE NodifiID__c = '%s' AND OwnerId = '%s'", $introducer->id, $ownerId)), 'records.0.Id');

        throw_unless(
            filled($introducerAccountId) && filled($introducerContactId),
            new RuntimeException('Introducer Account and Contact not synced to NodifiCRM during CoPilot Submission')
        );
        $opportunityData = CoPilot::fromApplicationAndIntroducer($this->application, $introducerAccountId, $introducerContactId)->toArray();

        try {
            Log::info('Push Opportunity to NodifiCRM', ['data' => $opportunityData]);
            $response = $salesforce->sobjects('Opportunity', [
                'method' => 'POST',
                'body' => $opportunityData,
            ]);

            if (data_get($response, 'success') === true) {
                Log::info('Opportunity pushed to NodifiCRM', ['response' => $response]);

                SyncApplicationEntities::dispatchSync($this->application, data_get($response, 'id'));

                return;
            }

            Log::error('Opportunity not pushed to NodifiCRM', ['response' => $response]);
        } catch (SalesforceException $salesforceException) {
            Log::error('Error pushing opportunity to NodifiCrm', [
                'data' => $opportunityData,
                'message' => $salesforceException->getMessage(),
                'response' => $salesforceException->getResponse()?->getBody(),
            ]);

            throw $salesforceException;
        }
    }
}
