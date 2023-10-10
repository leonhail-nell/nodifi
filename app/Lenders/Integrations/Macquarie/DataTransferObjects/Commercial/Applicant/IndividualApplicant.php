<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\IndividualApplicant as BaseIndividualApplicant;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\OtherAddress;
use App\Lenders\Integrations\Macquarie\Enum\AuResidencyStatus;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\ResidentialStatus;
use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class IndividualApplicant extends BaseIndividualApplicant
{
    public ?string $accountantContactName;

    public ?Stringable $accountantContactPhone;

    public ?string $accountantFirmName;

    public YesNo $boFlag;

    public OtherAddress $address;

    public ?string $relatedPartyOccupation;

    public ?Employment $employment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'boFlag' => YesNo::from($parameters['boFlag']),
            'accountantContactPhone' => Str::of($parameters['accountantContactPhone'])->toMobileNumber(),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        $accountant = $person->application->references->first->isAccountant();
        $landlord = $person->application->references->first->isLandlord();

        return new self([
            'accountantContactName' => $accountant?->name,
            'accountantContactPhone' => $accountant?->phone,
            'accountantFirmName' => $accountant?->business_name,
            'boFlag' => ($person->isBeneficialOwner()) ? YesNo::yes() : YesNo::no(),
            'title' => strtoupper($person->title),
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'surname' => $person->last_name,
            'dateOfBirth' => $person->date_of_birth,
            'email' => $person->email,
            'licenceNumber' => $person->drivers_licence_number,
            'licenceCardNumber' => $person->drivers_licence_card_number,
            'licenceType' => $person->lender->macquarie->driversLicenceType ?: LicenceType::full(),
            'licenceState' => State::fromNodifi($person->drivers_licence_state),
            'mobile' => $person->mobile_phone,
            'workPhone' => $person->incomes->first->isCurrent()->employer_contact_phone,
            'residentialStatus' => ResidentialStatus::fromNodifi($person->occupancies->first->isCurrent()->residential_situation),
            'landlordName' => $landlord?->name,
            'landlordPhone' => $landlord?->phone,
            'auResidencyStatus' => AuResidencyStatus::citizenship($person->primary_country_of_citizenship),
            'guarantorFlag' => $person->isGuarantor() ? YesNo::yes() : YesNo::no(),
            'financialStatement' => FinancialStatement::fromModel($person),
            'relatedPartyOccupation' => $person->application->primaryBusiness()?->nature_of_business,
            'address' => OtherAddress::fromOccupancy($person->occupancies->first->isCurrent()),
            'employment' => $person->isTrustee() || $person->isPartnership() ? Employment::fromPerson($person) : null,
        ]);
    }

    public function toArray(): array
    {
        return collect(
            DataHelpers::arrayKeysToCase(array_merge(parent::toArray()), 'snake')
        )
            ->unless(! is_null($this->employment), fn (Collection $fields) => $fields->except('employment'))
            ->toArray();
    }
}
