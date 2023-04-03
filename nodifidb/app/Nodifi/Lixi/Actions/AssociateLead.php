<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;

class AssociateLead extends LixiAction
{
    public function execute(): void
    {
        if (! is_null(($application = $this->traveler->getPackage()->application())->salesChannel?->introducer)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant|null */
            $applicant = collect($application->personApplicant ?: [])->first->isPrimaryApplicant();

            $this->traveler->getApplication()->leads()->create([
                'application_type' => $this->request->input('loans.application_type') ?: ApplicationType::consumerIndividual()->value,
                'loan_type' => $this->request->input('loans.type') ?: LoanType::assetFinance()->value,
                'form' => (string) Form::tickNFlick(),
                'form_version' => 1,
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => $applicant?->personName?->firstName,
                'person_1_middle_name' => $applicant?->personName?->middleNames,
                'person_1_last_name' => $applicant?->personName?->surname,
                'person_1_email' => collect($applicant?->contact?->emailAddress)->first()->email,
                'person_1_mobile' => $applicant?->contact?->mobile?->number,
                'person_1_other_phone' => $applicant?->contact?->homePhone?->number,
            ]);
        }
    }
}
