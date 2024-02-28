<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\People\Requests\UpdatePersonRequest;
use App\Data\Data;
use App\Enums\Applications\BankruptcyClaimed;
use App\Enums\Applications\BankruptcyStatus;
use App\Enums\YesNo;
use Spatie\LaravelData\Optional;

class UpdatePersonData extends Data
{
    public function __construct(
        public string|Optional|null $first_name,
        public string|Optional|null $middle_name,
        public string|Optional|null $last_name,
        public string|Optional|null $date_of_birth,
        public string|Optional|null $mobile_phone,
        public string|Optional|null $other_phone,
        public string|Optional|null $email,
        public string|Optional|null $gender,
        public string|Optional|null $marital_status,
        public int|Optional|null $number_of_dependants,
        public string|Optional|null $age_of_dependants,
        public string|Optional|null $primary_country_of_citizenship,
        public string|Optional|null $secondary_country_of_citizenship,
        public string|Optional|null $visa_expiry_date,
        public string|Optional|null $visa,
        public string|Optional|null $drivers_licence_number,
        public string|Optional|null $drivers_licence_expiry,
        public string|Optional|null $drivers_licence_state,
        public string|Optional|null $drivers_licence_card_number,
        public string|Optional|null $medicare_number,
        public string|Optional|null $medicare_expiry,
        public string|Optional|null $medicare_position_on_card,
        public string|Optional|null $medicare_colour_of_card,
        public string|Optional|null $passport_number,
        public string|Optional|null $passport_country_of_issue,
        public string|Optional|null $passport_issue_date,
        public string|Optional|null $passport_expiry,
        public string|Optional|null $proof_of_age_card_number,
        public string|Optional|null $proof_of_age_card_state,
        public int|Optional|null $comprehensive_credit_score,
        public int|Optional|null $one_score,
        public int|Optional|null $one_to_one_score,
        public int|Optional|null $negative_data_score,
        public string|Optional|null $credit_status,
        public string|Optional|null $bankruptcy_declared_date,
        public string|Optional|null $bankruptcy_discharge_date,
        public string|Optional|null $previous_bankrupt,
        public BankruptcyStatus|Optional|null $bankruptcy_status,
    ) {
    }

    public static function fromUpdatePersonRequest(UpdatePersonRequest $request): self
    {
        $hasBankruptcyParameters = $request->has('creditInformation.bankruptcyClaimed') && $request->has('creditInformation.bankruptcyPart9');
        $bankruptcyClaimed = BankruptcyClaimed::tryFromNull($request->optional('creditInformation.bankruptcyClaimed'));
        $part9 = $request->boolean('creditInformation.bankruptcyPart9');

        return new static(
            first_name: $request->optional('personalDetails.firstName'),
            middle_name: $request->optional('personalDetails.middleName'),
            last_name: $request->optional('personalDetails.lastName'),
            date_of_birth: $request->optional('personalDetails.dateOfBirth'),
            mobile_phone: $request->optional('personalDetails.phone'),
            other_phone: $request->optional('personalDetails.otherPhone'),
            email: $request->optional('personalDetails.email'),
            gender: $request->optional('personalDetails.gender'),
            marital_status: $request->optional('personalDetails.maritalStatus'),
            number_of_dependants: $request->optional('dependants.numberOfDependants'),
            age_of_dependants: $request->has('dependants.ageOfDependants')
                ? (collect($request->input('dependants.ageOfDependants'))->join(',') ?: null)
                : Optional::create(),
            primary_country_of_citizenship: $request->optional('citizenshipInformation.primaryCountryOfCitizenship'),
            secondary_country_of_citizenship: $request->optional('citizenshipInformation.secondaryCountryOfCitizenship'),
            visa_expiry_date: $request->optional('citizenshipInformation.visaExpiryDate'),
            visa: $request->optional('citizenshipInformation.visaType'),
            drivers_licence_number: $request->optional('idInformation.driversLicence.licenceNumber'),
            drivers_licence_expiry: $request->optional('idInformation.driversLicence.expiryDate'),
            drivers_licence_state: $request->optional('idInformation.driversLicence.issuingState'),
            drivers_licence_card_number: $request->optional('idInformation.driversLicence.cardNumber'),
            medicare_number: $request->optional('idInformation.medicare.number'),
            medicare_expiry: $request->optional('idInformation.medicare.expiryDate'),
            medicare_position_on_card: $request->optional('idInformation.medicare.position'),
            medicare_colour_of_card: $request->optional('idInformation.medicare.cardType'),
            passport_number: $request->optional('idInformation.passport.number'),
            passport_country_of_issue: $request->optional('idInformation.passport.countryOfIssue'),
            passport_issue_date: $request->optional('idInformation.passport.issueDate'),
            passport_expiry: $request->optional('idInformation.passport.expiryDate'),
            proof_of_age_card_number: $request->optional('idInformation.proofOfAge.number'),
            proof_of_age_card_state: $request->optional('idInformation.proofOfAge.issuingState'),
            comprehensive_credit_score: $request->optional('creditInformation.comprehensiveCreditScore'),
            one_score: $request->optional('creditInformation.oneScore'),
            one_to_one_score: $request->optional('creditInformation.oneToOneScore'),
            negative_data_score: $request->optional('creditInformation.negativeDataScore'),
            credit_status: $request->optional('creditInformation.creditDefaults'),
            bankruptcy_declared_date: $request->optional('creditInformation.bankruptcyDeclaredDate'),
            bankruptcy_discharge_date: $request->optional('creditInformation.bankruptcyDischargedDate'),
            previous_bankrupt: $hasBankruptcyParameters
                ? YesNo::fromBooleanValue($bankruptcyClaimed?->hasBankruptcy())?->value
                : Optional::create(),
            bankruptcy_status: $hasBankruptcyParameters
                ? match (true) {
                    is_null($bankruptcyClaimed) => null,
                    $bankruptcyClaimed === BankruptcyClaimed::Discharged && $part9 => BankruptcyStatus::DischargedPart9,
                    $bankruptcyClaimed === BankruptcyClaimed::Discharged && ! $part9 => BankruptcyStatus::DischargedBankrupt,
                    $bankruptcyClaimed === BankruptcyClaimed::Current && $part9 => BankruptcyStatus::CurrentlyPart9,
                    $bankruptcyClaimed === BankruptcyClaimed::Current && ! $part9 => BankruptcyStatus::CurrentlyBankrupt,
                }
                : Optional::create(),
        );
    }
}
