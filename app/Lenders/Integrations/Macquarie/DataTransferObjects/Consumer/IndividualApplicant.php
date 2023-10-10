<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\IndividualApplicant as BaseIndividualApplicant;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\OtherAddress;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
use App\Lenders\Integrations\Macquarie\Enum\AuResidencyStatus;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\ResidentialStatus;
use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Support\Collection;

final class IndividualApplicant extends BaseIndividualApplicant
{
    public ApplicantType $individualApplicantType;

    public Employment $employment;

    public FinancialStatement $financialStatement;

    public ?YesNo $soleTrader;

    public OtherAddress $address;

    public ?OtherAddress $previousAddress;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'individualApplicantType' => ApplicantType::from($parameters['individualApplicantType']),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        $landlord = $person->application->references->first->isLandlord();

        return new self([
            'individualApplicantType' => ($person->isNonBorrower()) ? ApplicantType::nonBorrowerSpouse() : ApplicantType::individual(),
            'title' => strtoupper($person->title),
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'otherName' => null,
            'surname' => $person->last_name,
            'dateOfBirth' => $person->date_of_birth,
            'email' => $person->email,
            'licenceNumber' => $person->drivers_licence_number,
            'licenceCardNumber' => $person->drivers_licence_card_number,
            'licenceType' => $person->lender->macquarie->driversLicenceType ?: LicenceType::full(),
            'licenceState' => State::fromNodifi($person->drivers_licence_state),
            'mobile' => $person->mobile_phone,
            'workPhone' => $person->incomes->first?->isCurrent()?->employer_contact_phone,
            'residentialStatus' => ResidentialStatus::fromNodifi($person->occupancies->first->isCurrent()->residential_situation),
            'landlordName' => $landlord?->name,
            'landlordPhone' => $landlord?->phone,
            'auResidencyStatus' => AuResidencyStatus::citizenship($person->primary_country_of_citizenship),
            'soleTrader' => (string) $person->application->calculation->application_type === ApplicationType::commercialSoleTrader()->value ? YesNo::yes() : YesNo::no(),
            'guarantorFlag' => YesNo::no(),
            'employment' => Employment::fromPerson($person),
            'financialStatement' => FinancialStatement::fromModel($person),
            'address' => OtherAddress::fromOccupancy($person->occupancies->first->isCurrent()),
            'previousAddress' => ($person->occupancies->first->isPrevious()) ? OtherAddress::fromOccupancy($person->occupancies->first->isPrevious()) : null,
        ]);
    }

    public function toArray(): array
    {
        return collect(
            DataHelpers::arrayKeysToCase(array_merge(parent::toArray()), 'snake')
        )
            ->unless($this->address->yearsAtAddress < 3, fn (Collection $fields) => $fields->except('previous_address'))
            ->unless(! is_null($this->previousAddress), fn (Collection $fields) => $fields->except('previous_address'))
            ->unless(ResidentialStatus::from($this->residentialStatus)->equals(ResidentialStatus::renting()),
                fn (Collection $fields) => $fields->except(['landlord_name', 'landlord_phone'])
            )
            ->toArray();
    }
}
