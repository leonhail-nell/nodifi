<?php

declare(strict_types=1);

namespace App\Actions\Referral;

use App\Actions\Applications\Templates\CreateCommercialCompanyApplication;
use App\Data\Referral\ReferralData;
use App\Enums\YesNo;
use App\Events\Application\Created;
use App\Events\Lead\Created as LeadCreated;
use App\Models\Application\Application;

class CreateReferral
{
    public function __construct(
        private CreateCommercialCompanyApplication $createCommercialApplication,
    ) {}

    public function __invoke(ReferralData $referralData): Application
    {
        /** @var \App\Models\Application\Application */
        $application = $referralData->formType->isAfxCoPilot()
           ? $this->coPilotApplication($referralData)
           : Application::forceCreate([
               'group_id' => $referralData->groupId,
               'owner_user_id' => $referralData->ownerId,
               'referred_by_id' => $referralData->referredById,
               'referred_to_id' => $referralData->referredToId,
           ]);

        /** @var \App\Models\Application\Lead */
        $lead = $application->leads()->forceCreate([
            'application_id' => $application->id,
            'application_type' => $referralData->applicationType,
            'loan_type' => $referralData->loanType,
            'form' => $referralData->formType,
            'form_version' => 1,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($referralData->isForBusinessPurposes)->value,
            'person_1_first_name' => $referralData->clientFirstName,
            'person_1_last_name' => $referralData->clientLastName,
            'person_1_email' => $referralData->clientEmail,
            'person_1_mobile' => $referralData->clientMobile,
            'person_1_other_phone' => $referralData->clientOtherPhone,
            'person_1_address_1_state' => $referralData->clientState,
            'purchase_1_purchase_price' => $referralData->loanAmount?->toFloat(),
            'purchase_1_kind' => $referralData->purchase?->value,
            'external_id' => $referralData->externalId,
            'notes' => $referralData->notes,
            'employer_name' => $referralData->employerName,
            'client_permission_given' => $referralData->clientPermissionGiven,
            'should_expand' => $referralData->formType->isAfxCoPilot(),
        ]);

        event(new Created($application));
        event(new LeadCreated($lead));

        return $application->refresh();
    }

    private function coPilotApplication(ReferralData $referralData): Application
    {
        $application = $this->createCommercialApplication->__invoke($referralData->groupId, $referralData->ownerId, false);

        $application->forceFill([
            'hybrid_tnf' => false,
            'referred_by_id' => $referralData->referredById,
            'referred_to_id' => $referralData->referredToId,
        ]);
        $application->save();

        return $application->refresh();
    }
}
