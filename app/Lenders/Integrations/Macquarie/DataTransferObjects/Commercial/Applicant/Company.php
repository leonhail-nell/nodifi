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
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Company extends Business
{
    public ?string $accountantContactName;

    public Stringable $accountantContactPhone;

    public ?string $accountantFirmName;

    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualApplicant[] */
    public ?array $businessPersons;

    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualBeneficialOwner[] */
    public ?array $beneficialOwners;

    public YesNo $isPpbRba;

    public YesNo $isProprietaryCompany;

    public Address $postalAddress;

    public Address $ppbAddress;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'accountantContactPhone' => Str::of($parameters['accountantContactPhone'])->toMobileNumber(),
            'isPostalRba' => YesNo::tryFrom($parameters['isPostalRba']),
            'isPpbRba' => YesNo::tryFrom($parameters['isPostalRba']),
        ]));
    }

    public static function fromBusiness(NodifiBusiness $business): self
    {
        $accountant = $business->application->references->first->isAccountant();

        return new self([
            'accountantContactName' => $accountant?->name,
            'accountantContactPhone' => $accountant?->phone,
            'accountantFirmName' => $accountant?->business_name,
            'abn' => $business->abn_number ?: $business->application->primaryBusiness()?->abn_number,
            'name' => $business->registered_business_name ?: $business->business_legal_name,
            'businessNum' => $business->acn_number,
            'industry' => $business->nature_of_business ?: $business->application->primaryBusiness()?->nature_of_business,
            'isPostalRba' => YesNo::yes(),
            'isPpbRba' => YesNo::yes(),
            'isProprietaryCompany' => $business->lender->macquarie->isProprietaryCompany,
            'fullName' => $business->business_legal_name,
            'telephone' => $business->business_phone_number ?: $business->application->getPrimaryPerson()?->mobile_phone,
            'address' => Address::fromAddress($business->addresses->first()),
            'yearsEstablised' => $business->years_active,
            'businessPersons' => self::mapDirectors($business->application),
            'beneficialOwners' => self::mapBeneficialOwner($business->application),
            'postalAddress' => Address::fromAddress($business->addresses->first()),
            'ppbAddress' => Address::fromAddress($business->addresses->first()),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_of_strings(parent::toArray(), except: [
            'businessPersons',
            'accountantContactPhone',
        ]), 'snake');
    }

    private static function mapDirectors(Application $application)
    {
        return $application->people
            ->filter->isDirector()
            ->map(fn (Person $person) => IndividualApplicant::fromPerson($person))
            ->values()
            ->toArray();
    }

    private static function mapBeneficialOwner(Application $application)
    {
        return $application->people
            ->filter->isBeneficialOwner()
            ->map(fn (Person $person) => IndividualBeneficialOwner::fromPerson($person))
            ->values()
            ->toArray();
    }
}
