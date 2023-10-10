<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Address;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Business;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business as NodifiBusiness;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

final class Partner extends Business
{
    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualApplicant[] */
    public ?array $individualPartner;

    public YesNo $isPpbRba;

    public YesNo $isProprietaryCompany;

    public Address $postalAddress;

    public Address $ppbAddress;

    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Company[] */
    public ?array $companyPartner;

    public static function fromBusiness(NodifiBusiness $business): self
    {
        return new self([
            'abn' => $business->abn_number,
            'name' => $business->registered_business_name,
            'businessNum' => $business->acn_number,
            'industry' => $business->nature_of_business,
            'isPostalRba' => YesNo::yes(),
            'isPpbRba' => YesNo::yes(),
            'isProprietaryCompany' => $business->lender->macquarie->isProprietaryCompany,
            'fullName' => $business->business_legal_name,
            'telephone' => $business->application->getPrimaryPerson()?->mobile_phone,
            'address' => Address::fromAddress($business->addresses->first()),
            'yearsEstablised' => $business->years_active,
            'individualPartner' => self::mapIndividualPartners($business->application),
            'companyPartner' => self::mapCompanyPartners($business->application),
            'postalAddress' => Address::fromAddress($business->addresses->first()),
            'ppbAddress' => Address::fromAddress($business->addresses->first()),
        ]);
    }

    private static function mapIndividualPartners(Application $application)
    {
        return $application->people
            ->filter->isPartner()
            ->map(fn (Person $person) => IndividualApplicant::fromPerson($person))
            ->values()
            ->toArray();
    }

    private static function mapCompanyPartners(Application $application)
    {
        return $application->businesses
            ->filter->isPartner()
            ->map(fn (NodifiBusiness $business) => Company::fromBusiness($business))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return
            collect(
                DataHelpers::arrayKeysToCase(array_merge(parent::toArray()), 'snake')
            )
                ->unless(
                    empty($this->individualPartner),
                    fn (Collection $fields) => $fields->except('company_partner'),
                    fn (Collection $fields) => $fields->except('individual_partner')
                )
                ->toArray();
    }
}
