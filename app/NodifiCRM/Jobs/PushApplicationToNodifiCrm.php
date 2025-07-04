<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Leads\Data\UtmData;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\Lead;
use App\Models\Application\Note;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\Assister as AssisterEnum;
use App\NodifiCRM\Data\AttributionData;
use App\NodifiCRM\Data\CoPilot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use Omniphx\Forrest\Exceptions\SalesforceException;
use RuntimeException;

final class PushApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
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

        if (is_null($assisterId = Assister::firstWhere('slug', AssisterEnum::nodifiReferralHub()->value)?->id)) {
            throw new RuntimeException('Assister for nodifi referral hub must exist to push co-pilot application.');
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
                $opportunityId = data_get($response, 'id');

                if ($this->application->lead) {
                    $noteContent = $this->formatNotes(
                        $this->application->lead->notes,
                        Purchase::tryFrom($this->application->lead->purchase_1_kind)
                    ).UtmData::fromLead($this->application->lead)->asNotesString();

                    $note = Note::create([
                        'application_id' => $this->application->id,
                        'content' => $noteContent,
                        'subject' => 'Submission Notes',
                        'public' => true,
                        'created_by_id' => $this->application->referredBy->id,
                    ]);
                    SyncNoteToNodifiCrm::dispatch($this->application, $note);
                }

                PushAttributionToNodifiCRM::dispatch(
                    AttributionData::fromApplicationIntroducerAndOpportunity(
                        application: $this->application,
                        introducerAccount: $introducerAccountId,
                        introducerContact: $introducerContactId,
                        opportunity: $opportunityId,
                    ));

                match (true) {
                    $this->application->isCoPilot() => $this->handleCoPilotOpportunity($opportunityId, $assisterId),
                    filled($lead = $this->application->lead) => $this->handleTickFlickOpportunity($lead, $opportunityId),
                    default => Log::info('Unable to sync relevant Entities from the Application', ['application' => $this->application->id]),
                };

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

    private function handleCoPilotOpportunity(string $opportunityId, string $assisterId): void
    {
        if (is_null($this->application->getActiveAssisterSubmission())) {
            $this->application->assisterSubmissions()->forceCreate([
                'active' => true,
                'external_reference' => $opportunityId,
                'assister_id' => $assisterId,
            ]);
        }

        SyncApplicationEntities::dispatch($this->application, $opportunityId);
    }

    private function handleTickFlickOpportunity(Lead $lead, string $opportunityId): void
    {
        $lead->update([
            'nodifi_crm_reference' => $opportunityId,
        ]);

        match ($this->application->applicant_type) {
            ApplicantType::business() => SyncApplicationEntities::dispatch($this->application, $opportunityId),
            ApplicantType::person() => SyncApplicationIndividuals::dispatch($this->application, $opportunityId),
            default => Log::info('Unable to sync relevant Entities from the Application due to unknown applicant type', ['application' => $this->application->id]),
        };
    }

    private function formatNotes(?string $notes, ?Purchase $purchaseKind): ?string
    {
        return match (true) {
            filled($notes) && filled($purchaseKind) => sprintf('%s \n\nLoan Purpose: %s', $notes, $purchaseKind->label),
            is_null($notes) && filled($purchaseKind) => sprintf('Loan Purpose: %s', $purchaseKind->label),
            default => $notes,
        };
    }
}
