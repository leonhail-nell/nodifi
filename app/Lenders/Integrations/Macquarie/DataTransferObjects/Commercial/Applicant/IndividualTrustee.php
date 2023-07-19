<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust\Beneficiaries;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust\Trust;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;

final class IndividualTrustee extends Trust
{
    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualApplicant[] */
    public array $individualTrustee;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'activityPurpose' => $business->nature_of_business,
            'fullName' => $business->business_legal_name,
            'organisationABN' => $business->abn_number,
            'organisationType' => $business->lender->macquarie->organisationType,
            'trusteeBusinessName' => $business->registered_business_name,
            'beneficiaries' => self::mapBeneficiaries($business->application),
            'individualTrustee' => self::mapIndividualTrustee($business->application),
        ]);
    }

    private static function mapIndividualTrustee(Application $application)
    {
        return $application->people
            ->filter->isTrustee()
            ->map(fn (Person $person) => IndividualApplicant::fromPerson($person))
            ->values()
            ->toArray();
    }

    private static function mapBeneficiaries(Application $application)
    {
        return $application->people
            ->filter->isTrustee()
            ->map(fn (Person $person) => Beneficiaries::fromPerson($person))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_of_strings(parent::toArray()), 'snake');
    }
}
