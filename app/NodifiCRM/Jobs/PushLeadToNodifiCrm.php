<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Enums\YesNo;
use App\Leads\Data\IntroducerData;
use App\Leads\Data\UtmData;
use App\Models\Application\Lead;
use App\Models\Application\Note;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Data\AttributionData;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class PushLeadToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Lead $lead) {}

    public function handle(Client $salesforce): void
    {
        if (filled($this->lead->nodifi_crm_reference)) {
            Log::info('Lead already pushed to NodifiCRM, skipping duplicate push');

            return;
        }

        if ($this->preventLeadCreation($this->lead->form)) {
            return;
        }

        // We prevent leads from being pushed to NodifiCRM if they are referred to an assister submission hub
        if (filled($this->lead->application?->referredTo) && $this->lead->application->referredTo->trigger_assister_submission) {
            Log::info('Referred to is an assister submission, skipping NodifiCRM push');

            return;
        }

        if (! $this->lead->application) {
            return;
        }

        if (! $this->lead->application->owner) {
            return;
        }

        if (! $this->lead->application->group->usesNodifiCrm()) {
            return;
        }

        $leadSource = $this->lead->form->toLeadSource();
        $loanAmount = $this->lead->application->loan?->amount ?? $this->lead->purchase_1_purchase_price;

        $data = array_filter([
            'NodifiLead__c' => $this->lead->id,
            'NodifiApplication__c' => $this->lead->application->id,
            'BrokerGroupId__c' => $this->lead->application->group->id,
            'LoanType__c' => $this->lead->loan_type,
            'Email' => $this->lead->person_1_email,
            'Company' => $this->lead->business_1_name,
            'State' => $this->lead->person_1_address_1_state,
            'FinanceForBusinessUse__c' => $this->lead->finance_for_business_purposes ?: YesNo::No->value,
            'IndividualEmail__c' => $this->lead->person_1_email,
            'FirstName' => $this->lead->person_1_first_name,
            'LastName' => $this->lead->person_1_last_name,
            'MobilePhone' => $this->lead->person_1_mobile,
            'Phone' => $this->lead->person_1_other_phone,
            'IndividualFirstName__c' => $this->lead->person_1_first_name,
            'IndividualLastName__c' => $this->lead->person_1_last_name,
            'IndividualMobilePhone__c' => $this->lead->person_1_mobile,
            'LeadType__c' => filled($this->lead->business_1_name) ? 'Organisation' : 'Individual',
            'PreferredLoanAmount__c' => $loanAmount,
            'NodifiApplicationExternalID__c' => $this->lead->application->id,
            'LeadSource' => $leadSource?->value,
            'ReferralType__c' => $this->lead->form?->toReferralType()?->value,
            'IsIntegration__c' => true,
        ]);

        $ownerId = data_get($salesforce->query(sprintf("SELECT Id FROM User WHERE NodifiUserId__c = '%s'", $this->lead->application->owner->id)), 'records.0.Id');

        if (filled($introducer = $this->lead->application->referredBy)) {
            $shouldSyncIntroducer = is_null($introducer->nodificrm_id) && is_null($introducer->defaultGroup?->nodificrm_id);

            if ($shouldSyncIntroducer) {
                SyncIntroducer::dispatchSync(
                    $introducer,
                    $this->lead->application->owner
                );
            }

            $data['IntroducerAccount__c'] = $shouldSyncIntroducer
                ? data_get($salesforce->query(sprintf("SELECT Id FROM Account WHERE NodifiID__c = '%s' AND OwnerId = '%s'", $introducer->defaultGroup->id, $ownerId)), 'records.0.Id')
                : $introducer->defaultGroup?->nodificrm_id;
            $data['Introducer__c'] = $shouldSyncIntroducer
                ? data_get($salesforce->query(sprintf("SELECT Id FROM Contact WHERE NodifiID__c = '%s' AND OwnerId = '%s'", $introducer->id, $ownerId)), 'records.0.Id')
                : $introducer->nodificrm_id;
        }

        $privateIntroducer = IntroducerData::fromLead($this->lead);

        if ($privateIntroducer->shouldCreate()) {
            SyncPrivateIntroducer::dispatchSync($privateIntroducer, $this->lead->application->owner);

            $data['IntroducerAccount__c'] = data_get($salesforce->query(sprintf("SELECT Id FROM Account WHERE NodifiID__c = '%s' AND OwnerId = '%s'", $privateIntroducer->businessHash(), $ownerId)), 'records.0.Id');
            $data['Introducer__c'] = data_get($salesforce->query(sprintf("SELECT Id FROM Contact WHERE NodifiID__c = '%s' AND OwnerId = '%s'", $privateIntroducer->individualHash(), $ownerId)), 'records.0.Id');
        }

        // Some forms are always for a specific owner, so we set it, otherwise Salesforce handles the distribution.
        if ($this->lead->form->isNodifiCX() || $this->lead->form->isEmbr()) {
            $data['OwnerId'] = $ownerId;
            $data['Direct_Allocation__c'] = true;
        }

        try {
            Log::info('Push Lead to NodifiCRM', ['data' => $data]);
            $response = $salesforce->sobjects('Lead', [
                'method' => 'POST',
                'body' => $data,
            ]);

            if (data_get($response, 'success') === true) {
                Log::info('Lead pushed to NodifiCRM', ['response' => $response]);

                $this->lead->update([
                    'nodifi_crm_reference' => data_get($response, 'id'),
                ]);

                $noteContent = $this->formatNotes(
                    $this->lead->notes,
                    Purchase::tryFrom($this->lead->purchase_1_kind)
                ).UtmData::fromLead($this->lead)->asNotesString();

                $note = Note::create([
                    'application_id' => $this->lead->application->id,
                    'content' => $noteContent,
                    'subject' => 'Submission Notes',
                    'public' => true,
                    'created_by_id' => $introducer?->id ?: $this->lead->application->owner->id,
                ]);

                SyncNoteToNodifiCrm::dispatch($this->lead->application, $note);

                PushAttributionToNodifiCRM::dispatch(AttributionData::fromLeadAndIntroducer(
                    lead: $this->lead,
                    introducerAccount: $data['IntroducerAccount__c'] ?? null,
                    introducerContact: $data['Introducer__c'] ?? null,
                ));
            } else {
                Log::info('Lead not pushed to NodifiCRM', ['response' => $response]);
            }
        } catch (Exception $e) {
            Log::error('Error pushing lead to NodifiCrm', [
                'data' => $data,
                'message' => $e->getMessage(),
                'response' => $e instanceof ClientException ? $e->getResponse()->getBody() : '',
            ]);
        }
    }

    private function formatNotes(?string $notes, ?Purchase $purchaseKind): ?string
    {
        return match (true) {
            filled($notes) && filled($purchaseKind) => sprintf('%s \n\nLoan Purpose: %s', $notes, $purchaseKind->label),
            is_null($notes) && filled($purchaseKind) => sprintf('Loan Purpose: %s', $purchaseKind->label),
            default => $notes,
        };
    }

    private function preventLeadCreation(?Form $leadForm): bool
    {
        return match (true) {
            $leadForm?->isAfxCoPilot() => true,
            $leadForm?->isMyCrmCoPilot() => true,
            $leadForm?->isNodifiCrm() => true,
            default => false,
        };
    }
}
