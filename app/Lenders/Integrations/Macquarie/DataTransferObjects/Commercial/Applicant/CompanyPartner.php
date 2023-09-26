<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust\Beneficiaries;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust\Trust;
use App\Models\Application\Business;

final class CompanyPartner extends Trust
{
    public Company $companyTrustee;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'activityPurpose' => $business->nature_of_business,
            'fullName' => $business->business_legal_name,
            'organisationABN' => $business->abn_number,
            'organisationType' => $business->lender->macquarie->organisationType,
            'trusteeBusinessName' => $business->registered_business_name,
            'beneficiaries' => [
                Beneficiaries::fromPerson($business->application->getPrimaryPerson()),
            ],
            'companyTrustee' => Company::fromBusiness($business->application->businesses->first->isTrustee()),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_of_strings(parent::toArray()), 'snake');
    }
}
