<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Enums\YesNo;
use App\Models\Application\Person;
use App\Values\AustralianPhoneNumber;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PersonDetails extends Component
{
    public function __construct(
        private Person $person,
        private bool $personalDetails = true,
        private bool $idInformation = true,
        private bool $creditInformation = true,
        private bool $addressHistory = true,
        private bool $assetsAndLiabilities = true,
        private bool $incomes = true,
        private bool $generalExpenses = true,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.person-details', [
            'person' => $this->person,
            'addresses' => $this->person->occupancies,

            'personalDetails' => $this->personalDetails,
            'idInformation' => $this->idInformation,
            'creditInformation' => $this->creditInformation,
            'addressHistory' => $this->addressHistory,
            'assetsAndLiabilities' => $this->assetsAndLiabilities,
            'incomes' => $this->incomes,
            'generalExpenses' => $this->generalExpenses,

            'title' => $this->person->display_name ?? '-',
            'dateOfBirth' => $this->person->date_of_birth?->format('d/m/Y') ?? '-',
            'phone' => AustralianPhoneNumber::make($this->person->mobile_phone ?? '')->formatted() ?: '-',
            'otherPhone' => AustralianPhoneNumber::make($this->person->other_phone ?? '')->formatted() ?: '-',
            'gender' => $this->person->gender ?? '-',
            'maritalStatus' => $this->person->marital_status ?? '-',
            'ageOfDependants' => $this->person->age_of_dependants ?? '-',
            'email' => $this->person->email ?? '-',
            'otherFullname' => $this->person->otherFullname() ?? '-',
            'primaryCitizenship' => $this->person->primary_country_of_citizenship ?? '-',
            'secondaryCitizenship' => $this->person->secondary_country_of_citizenship ?? '-',
            'visa' => $this->person->visa ?? '-',
            'visaExpiryDate' => $this->person->visa_expiry_date?->format('d/m/Y') ?? '-',

            'isDriversLicencePopulated' => $this->person->isDriversLicencePopulated(),
            'driversLicenceNumber' => $this->person->drivers_licence_number ?? '-',
            'driversLicenceExpiryDate' => $this->person->drivers_licence_expiry?->format('d/m/Y') ?? '-',
            'driversLicenceIssuingState' => $this->person->drivers_licence_state ?? '-',
            'driversLicenceCardNumber' => $this->person->drivers_licence_card_number ?? '-',

            'isMedicarePopulated' => $this->person->isMedicarePopulated(),
            'medicareNumber' => $this->person->medicare_number ?? '-',
            'medicarePositionOnCard' => $this->person->medicare_position_on_card ?? '-',
            'medicareExpiryDate' => $this->person->medicare_expiry?->format('d/m/Y') ?? '-',
            'medicareColourOfCard' => $this->person->medicare_colour_of_card ?? '-',

            'isPassportPopulated' => $this->person->isPassportPopulated(),
            'passportNumber' => $this->person->passport_number ?? '-',
            'passportCountryOfIssue' => $this->person->passport_country_of_issue ?? '-',
            'passportIssueDate' => $this->person->passport_issue_date?->format('d/m/Y') ?? '-',
            'passportExpiryDate' => $this->person->passport_expiry?->format('d/m/Y') ?? '-',

            'isProofOfAgeCardPopulated' => $this->person->isProofOfAgePopulated(),
            'proofOfAgeCardNumber' => $this->person->proof_of_age_card_number ?? '-',
            'proofOfAgeCardIssuingState' => $this->person->proof_of_age_card_state ?? '-',

            'comprehensiveCreditScore' => $this->person->comprehensive_credit_score ?? '-',
            'oneScore' => $this->person->one_score ?? '-',
            'negativeDataScore' => $this->person->negative_data_score ?? '-',
            'vedaOneToOneScore' => $this->person->one_to_one_score ?? '-',
            'creditDefaults' => $this->person->credit_status ?? '-',
            'previouslyBankrupt' => $this->bankruptcyStatus(),
            'bankruptcyDeclaredDate' => $this->person->bankruptcy_declared_date?->format('d/m/Y') ?? '-',
            'bankruptcyDischargedDate' => $this->person->bankruptcy_discharge_date?->format('d/m/Y') ?? '-',
        ]);
    }

    public function bankruptcyStatus(): string
    {
        if (! YesNo::tryFromNull($this->person->previous_bankrupt)?->toBoolean()) {
            return YesNo::No->value;
        }

        if (filled($this->person->bankruptcy_status)) {
            return sprintf(
                '%s - %s',
                YesNo::Yes->value,
                $this->person->bankruptcy_status->value
            );
        }

        return YesNo::Yes->value;
    }
}
