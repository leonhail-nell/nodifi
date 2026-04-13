<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Enums\YesNo;
use App\Leads\Data\IntroducerData;
use App\Leads\Data\UtmData;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Data\AttributionData;
use App\Salesforce\Actions\CreateLeadAction;
use App\Salesforce\Actions\FindAccountAction;
use App\Salesforce\Actions\FindContactAction;
use App\Salesforce\Actions\FindUserByNodifiIdAction;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use App\Values\AustralianPhoneNumber;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;

#[Queue('nodificrm')]
class PushLeadToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public Lead $lead) {}

    public function handle(
        FindUserByNodifiIdAction $findUser,
        CreateLeadAction $createLead,
        FindAccountAction $findAccount,
        FindContactAction $findContact,
    ): void {
        if (filled($this->lead->nodifi_crm_reference)) {
            Log::info('Lead already pushed to NodifiCRM, skipping duplicate push');

            return;
        }

        if ($this->preventLeadCreation($this->lead->form)) {
            Log::info('Lead to NodifiCRM prevented, due to form type', [
                'lead_id' => $this->lead->id,
                'form' => (string) $this->lead->form,
            ]);

            return;
        }

        if (! $this->lead->application?->owner || ! $this->lead->application->group->usesNodifiCrm()) {
            return;
        }

        $leadSource = $this->lead->form?->toLeadSource();
        $loanAmount = $this->lead->application->loan->amount ?? $this->lead->purchase_1_purchase_price ?? 0;

        $data = array_filter([
            'NodifiLead__c' => $this->lead->id,
            'NodifiApplication__c' => $this->lead->application->id,
            'BrokerGroupId__c' => $this->lead->application->group?->id,
            'LoanType__c' => $this->lead->loan_type,
            'Email' => $this->lead->person_1_email,
            'Company' => $this->lead->business_1_name,
            'State' => $this->lead->person_1_address_1_state,
            'FinanceForBusinessUse__c' => $this->lead->finance_for_business_purposes ?: YesNo::No->value,
            'IndividualEmail__c' => $this->lead->person_1_email,
            'FirstName' => $this->lead->person_1_first_name,
            'LastName' => $this->lead->person_1_last_name,
            'MobilePhone' => filled($this->lead->person_1_mobile)
                ? AustralianPhoneNumber::make($this->lead->person_1_mobile)->value()
                : null,
            'Phone' => filled($this->lead->person_1_other_phone)
                ? AustralianPhoneNumber::make($this->lead->person_1_other_phone)->value()
                : null,
            'IndividualFirstName__c' => $this->lead->person_1_first_name,
            'IndividualLastName__c' => $this->lead->person_1_last_name,
            'IndividualMobilePhone__c' => filled($this->lead->person_1_mobile)
                ? AustralianPhoneNumber::make($this->lead->person_1_mobile)->value()
                : null,
            'LeadType__c' => filled($this->lead->business_1_name) ? 'Organisation' : 'Individual',
            'PreferredLoanAmount__c' => $loanAmount,
            'NodifiApplicationExternalID__c' => $this->lead->application->id,
            'LeadSource' => $leadSource?->value,
            'ReferralType__c' => $this->lead->form?->toReferralType()?->value,
            'IsIntegration__c' => true,
        ]);

        try {
            $salesforceUser = $findUser->__invoke($this->lead->application->owner->id);
        } catch (UnexpectedRecordsException $e) {
            Log::error('Could not identify Salesforce user for lead owner', [
                'owner_id' => $this->lead->application->owner->id,
                'message' => $e->getMessage(),
            ]);

            return;
        }

        if (filled($introducer = $this->lead->application->referredBy)) {
            $shouldSyncIntroducer = ! $introducer->nodificrm_id && ! $introducer->defaultGroup?->nodificrm_id;

            if ($shouldSyncIntroducer && $introducer->defaultGroup) {
                SyncIntroducer::dispatchSync($introducer, $this->lead->application->owner);

                try {
                    $data['IntroducerAccount__c'] = $findAccount->__invoke((string) $introducer->defaultGroup->id, $salesforceUser->id)->id;
                } catch (UnexpectedRecordsException $e) {
                    Log::warning('Failed to find introducer account', [
                        'introducer_group_id' => $introducer->defaultGroup->id,
                        'error' => $e->getMessage(),
                    ]);
                }

                try {
                    $data['Introducer__c'] = $findContact->__invoke((string) $introducer->id, $salesforceUser->id)->id;
                } catch (UnexpectedRecordsException $e) {
                    Log::warning('Failed to find introducer contact', [
                        'introducer_id' => $introducer->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            } else {
                $data['IntroducerAccount__c'] = $introducer->defaultGroup?->nodificrm_id;
                $data['Introducer__c'] = $introducer->nodificrm_id;
            }
        } elseif (($privateIntroducer = IntroducerData::fromLead($this->lead))->shouldCreate()) {
            SyncPrivateIntroducer::dispatchSync($privateIntroducer, $this->lead->application->owner);

            try {
                $data['IntroducerAccount__c'] = $findAccount->__invoke($privateIntroducer->businessHash(), $salesforceUser->id)->id;
            } catch (UnexpectedRecordsException $e) {
                Log::warning('Failed to find private introducer account', [
                    'business_hash' => $privateIntroducer->businessHash(),
                    'error' => $e->getMessage(),
                ]);
            }

            try {
                $data['Introducer__c'] = $findContact->__invoke($privateIntroducer->individualHash(), $salesforceUser->id)->id;
            } catch (UnexpectedRecordsException $e) {
                Log::warning('Failed to find private introducer contact', [
                    'individual_hash' => $privateIntroducer->individualHash(),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Some forms are always for a specific owner, so we set it, otherwise Salesforce handles the distribution.
        if ($this->lead->form?->isNodifiCx() || $this->lead->form?->isEmbr()) {
            $data['OwnerId'] = $salesforceUser->id;
            $data['Direct_Allocation__c'] = true;
        }

        try {
            Log::info('Push Lead to NodifiCRM', ['data' => $data]);

            $lead = $createLead->__invoke($data);

            Log::info('Lead pushed to NodifiCRM', ['lead_id' => $lead->id]);

            $this->lead->update([
                'nodifi_crm_reference' => $lead->id,
            ]);

            $noteContent = $this->formatNotes(
                $this->lead->notes,
                Purchase::tryFrom($this->lead->purchase_1_kind)
            ).UtmData::fromLead($this->lead)->asNotesString();

            $note = $this->lead->application->brokerNotes()->create([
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
        if (! $purchaseKind) {
            return $notes;
        }

        $purposeText = "Loan Purpose: {$purchaseKind->label}";

        return $notes ? "{$notes} \n\n{$purposeText}" : $purposeText;
    }

    private function preventLeadCreation(?Form $leadForm): bool
    {
        return match (true) {
            $leadForm?->isAfxCoPilot(),
            $leadForm?->isMyCrmCoPilot(),
            $leadForm?->isNodifiCrm(),
            $leadForm?->isLoanOptions() => true,
            default => false,
        };
    }
}
