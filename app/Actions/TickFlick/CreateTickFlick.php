<?php

declare(strict_types=1);

namespace App\Actions\TickFlick;

use App\Actions\Applications\Templates\CreateCommercialCompanyApplication;
use App\Data\TickFlick\TickFlickData;
use App\Enums\YesNo;
use App\Events\Application\Created;
use App\Events\Lead\Created as LeadCreated;
use App\Models\Application\Application;

class CreateTickFlick
{
    public function __construct(
        private CreateCommercialCompanyApplication $createCommercialApplication,
    ) {}

    public function __invoke(TickFlickData $tickFlickData): Application
    {
        /** @var \App\Models\Application\Application */
        $application = $tickFlickData->formType->isAfxCoPilot()
           ? $this->coPilotApplication($tickFlickData)
           : Application::forceCreate([
               'group_id' => $tickFlickData->groupId,
               'owner_user_id' => $tickFlickData->ownerId,
               'referred_by_id' => $tickFlickData->referredById,
               'referred_to_id' => $tickFlickData->referredToId,
           ]);

        /** @var \App\Models\Application\Lead */
        $lead = $application->leads()->forceCreate([
            'application_id' => $application->id,
            'application_type' => $tickFlickData->applicationType,
            'loan_type' => $tickFlickData->loanType,
            'form' => $tickFlickData->formType,
            'form_version' => 1,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($tickFlickData->isForBusinessPurposes),
            'person_1_first_name' => $tickFlickData->clientFirstName,
            'person_1_last_name' => $tickFlickData->clientLastName,
            'person_1_email' => $tickFlickData->clientEmail,
            'person_1_mobile' => $tickFlickData->clientMobile,
            'person_1_other_phone' => $tickFlickData->clientOtherPhone,
            'purchase_1_purchase_price' => $tickFlickData->loanAmount?->toFloat(),
            'purchase_1_kind' => $tickFlickData->purchase?->value,
            'notes' => $tickFlickData->notes,
            'employer_name' => $tickFlickData->employerName,
            'client_permission_given' => $tickFlickData->clientPermissionGiven,
        ]);

        event(new Created($application));
        event(new LeadCreated($lead));

        return $application->refresh();
    }

    private function coPilotApplication(TickFlickData $tickFlickData): Application
    {
        $application = $this->createCommercialApplication->__invoke($tickFlickData->groupId, $tickFlickData->ownerId, false);

        $application->forceFill([
            'hybrid_tnf' => false,
            'referred_by_id' => $tickFlickData->referredById,
            'referred_to_id' => $tickFlickData->referredToId,
        ]);
        $application->save();

        return $application->refresh();
    }
}
