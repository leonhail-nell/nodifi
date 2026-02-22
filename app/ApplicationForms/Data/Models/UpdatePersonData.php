<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\Enquiry\Requests\CreateOrUpdatePrimaryIndividualRequest;
use App\ApplicationForms\Enquiry\Requests\UpdateKeyContactRequest;
use App\ApplicationForms\People\Requests\CreatePersonRequest;
use App\ApplicationForms\People\Requests\UpdateBusinessDetailsRequest;
use App\ApplicationForms\People\Requests\UpdatePersonRequest;
use App\ApplicationForms\RoleTree\Requests\AddIndividualEntityToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddPersonToRoleTreeRequest;
use App\Data\Data;
use App\Enums\Applications\BankruptcyClaimed;
use App\Enums\Applications\BankruptcyStatus;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\YesNo;
use DateTimeInterface;
use RuntimeException;
use Spatie\LaravelData\Optional;

class UpdatePersonData extends Data
{
    public function __construct(
        public Optional|string|null $first_name,
        public Optional|string|null $middle_name,
        public Optional|string|null $last_name,
        public Optional|DateTimeInterface|null $date_of_birth,
        public Optional|string|null $mobile_phone,
        public Optional|string|null $other_phone,
        public Optional|string|null $email,
        public Optional|string|null $gender,
        public Optional|string|null $marital_status,
        public Optional|int|null $number_of_dependants,
        public Optional|string|null $age_of_dependants,
        public Optional|string|null $primary_country_of_citizenship,
        public Optional|string|null $secondary_country_of_citizenship,
        public Optional|DateTimeInterface|null $visa_expiry_date,
        public Optional|string|null $visa,
        public Optional|string|null $drivers_licence_number,
        public Optional|DateTimeInterface|null $drivers_licence_expiry,
        public Optional|string|null $drivers_licence_state,
        public Optional|string|null $drivers_licence_card_number,
        public Optional|string|null $medicare_number,
        public Optional|DateTimeInterface|null $medicare_expiry,
        public Optional|string|null $medicare_position_on_card,
        public Optional|string|null $medicare_colour_of_card,
        public Optional|string|null $passport_number,
        public Optional|string|null $passport_country_of_issue,
        public Optional|DateTimeInterface|null $passport_issue_date,
        public Optional|DateTimeInterface|null $passport_expiry,
        public Optional|string|null $proof_of_age_card_number,
        public Optional|string|null $proof_of_age_card_state,
        public Optional|int|null $comprehensive_credit_score,
        public Optional|int|null $one_score,
        public Optional|int|null $one_to_one_score,
        public Optional|int|null $negative_data_score,
        public Optional|string|null $credit_status,
        public Optional|DateTimeInterface|null $bankruptcy_declared_date,
        public Optional|DateTimeInterface|null $bankruptcy_discharge_date,
        public Optional|string|null $previous_bankrupt,
        public BankruptcyStatus|Optional|null $bankruptcy_status,
        public Optional|string|null $commercial_role,
        public Optional|string|null $other_first_name,
        public Optional|string|null $other_middle_name,
        public Optional|string|null $other_last_name,
        public Optional|bool $is_sole_trader,
        public Optional|string|null $abn,
        public Optional|DateTimeInterface|null $abn_registration_date,
        public Optional|DateTimeInterface|null $gst_registration_date,
        public Optional|AnzsicCode|null $anzsic_code,
        public Optional|string|null $individual_id,
    ) {}

    public static function fromUpdatePersonRequest(UpdatePersonRequest $request): self
    {
        $hasBankruptcyParameters = $request->has('creditInformation.bankruptcyClaimed') && $request->has('creditInformation.bankruptcyPart9');
        $bankruptcyClaimed = BankruptcyClaimed::tryFromNull($request->optional('creditInformation.bankruptcyClaimed'));
        $part9 = $request->boolean('creditInformation.bankruptcyPart9');

        return new static(
            first_name: $request->optional('personalDetails.firstName'),
            middle_name: $request->optional('personalDetails.middleName'),
            last_name: $request->optional('personalDetails.lastName'),
            date_of_birth: $request->optional(
                'personalDetails.dateOfBirth',
                fn () => $request->localDate('personalDetails.dateOfBirth'),
            ),
            mobile_phone: $request->optional('personalDetails.phone'),
            other_phone: $request->optional('personalDetails.otherPhone'),
            email: $request->optional('personalDetails.email'),
            gender: $request->optional('personalDetails.gender'),
            marital_status: $request->optional('personalDetails.maritalStatus'),
            other_first_name: $request->optional('personalDetails.otherFirstName'),
            other_middle_name: $request->optional('personalDetails.otherMiddleName'),
            other_last_name: $request->optional('personalDetails.otherLastName'),
            number_of_dependants: $request->optional(
                'dependants.numberOfDependants',
                fn ($val) => (int) $val
            ),
            age_of_dependants: $request->has('dependants.ageOfDependants')
                ? (collect($request->input('dependants.ageOfDependants'))->pluck('age')->join(','))
                : Optional::create(),
            primary_country_of_citizenship: $request->optional('citizenshipInformation.primaryCountryOfCitizenship'),
            secondary_country_of_citizenship: $request->optional('citizenshipInformation.secondaryCountryOfCitizenship'),
            visa_expiry_date: $request->optional(
                'citizenshipInformation.visaExpiryDate',
                fn () => $request->localDate('citizenshipInformation.visaExpiryDate'),
            ),
            visa: $request->optional('citizenshipInformation.visa'),
            drivers_licence_number: $request->optional('idInformation.driversLicence.licenceNumber'),
            drivers_licence_expiry: $request->optional(
                'idInformation.driversLicence.expiryDate',
                fn () => $request->localDate('idInformation.driversLicence.expiryDate'),
            ),
            drivers_licence_state: $request->optional('idInformation.driversLicence.state'),
            drivers_licence_card_number: $request->optional('idInformation.driversLicence.cardNumber'),
            medicare_number: $request->optional('idInformation.medicare.number'),
            medicare_expiry: $request->optional(
                'idInformation.medicare.expiryDate',
                fn () => $request->localDate('idInformation.medicare.expiryDate'),
            ),
            medicare_position_on_card: $request->optional('idInformation.medicare.cardPosition'),
            medicare_colour_of_card: $request->optional('idInformation.medicare.cardType'),
            passport_number: $request->optional('idInformation.passport.number'),
            passport_country_of_issue: $request->optional('idInformation.passport.countryOfIssue'),
            passport_issue_date: $request->optional(
                'idInformation.passport.issueDate',
                fn () => $request->localDate('idInformation.passport.issueDate'),
            ),
            passport_expiry: $request->optional(
                'idInformation.passport.expiryDate',
                fn () => $request->localDate('idInformation.passport.expiryDate'),
            ),
            proof_of_age_card_number: $request->optional('idInformation.proofOfAge.number'),
            proof_of_age_card_state: $request->optional('idInformation.proofOfAge.state'),
            comprehensive_credit_score: $request->optional(
                'creditInformation.comprehensiveCreditScore',
                fn ($val) => (int) $val
            ),
            one_score: $request->optional(
                'creditInformation.oneScore',
                fn ($val) => (int) $val
            ),
            one_to_one_score: $request->optional(
                'creditInformation.oneToOneScore',
                fn ($val) => (int) $val
            ),
            negative_data_score: $request->optional(
                'creditInformation.negativeDataScore',
                fn ($val) => (int) $val
            ),
            credit_status: $request->optional('creditInformation.creditDefaults'),
            bankruptcy_declared_date: $request->optional(
                'creditInformation.bankruptcyDeclaredDate',
                fn () => $request->localDate('creditInformation.bankruptcyDeclaredDate'),
            ),
            bankruptcy_discharge_date: $request->optional(
                'creditInformation.bankruptcyDischargedDate',
                fn () => $request->localDate('creditInformation.bankruptcyDischargedDate'),
            ),
            previous_bankrupt: $hasBankruptcyParameters
                ? YesNo::fromBooleanValue($bankruptcyClaimed?->hasBankruptcy())?->value
                : Optional::create(),
            bankruptcy_status: $hasBankruptcyParameters
                ? match (true) {
                    is_null($bankruptcyClaimed) || $bankruptcyClaimed === BankruptcyClaimed::Never => null,
                    $bankruptcyClaimed === BankruptcyClaimed::Discharged && $part9 => BankruptcyStatus::DischargedPart9,
                    $bankruptcyClaimed === BankruptcyClaimed::Discharged && ! $part9 => BankruptcyStatus::DischargedBankrupt,
                    $bankruptcyClaimed === BankruptcyClaimed::Current && $part9 => BankruptcyStatus::CurrentlyPart9,
                    $bankruptcyClaimed === BankruptcyClaimed::Current && ! $part9 => BankruptcyStatus::CurrentlyBankrupt,
                    default => throw new RuntimeException('Unknown bankruptcy status: '.$bankruptcyClaimed)
                }
            : Optional::create(),
            commercial_role: Optional::create(),
            is_sole_trader: $request->validated('personalDetails.isSoleTrader', false) ?? Optional::create(),
            abn: Optional::create(),
            abn_registration_date: Optional::create(),
            gst_registration_date: Optional::create(),
            anzsic_code: Optional::create(),
            individual_id: $request->optional('individualId'),
        );
    }

    public static function fromUpdateKeyContactRequest(UpdateKeyContactRequest $request): self
    {
        return static::defaultOptional([
            'first_name' => $request->optional('personalDetails.firstName'),
            'middle_name' => $request->optional('personalDetails.middleName'),
            'last_name' => $request->optional('personalDetails.lastName'),
            'mobile_phone' => $request->optional('personalDetails.phone'),
            'email' => $request->optional('personalDetails.email'),
            'commercial_role' => $request->optional('role'),
        ]);
    }

    public static function fromCreatePersonRequest(
        CreatePersonRequest
        |AddPersonToRoleTreeRequest
        |AddIndividualEntityToRoleTreeRequest
        |CreateOrUpdatePrimaryIndividualRequest $request,
    ): self {
        return static::defaultOptional([
            'first_name' => $request->optional('personalDetails.firstName'),
            'middle_name' => $request->optional('personalDetails.middleName'),
            'last_name' => $request->optional('personalDetails.lastName'),
            'mobile_phone' => $request->optional('personalDetails.phone'),
            'email' => $request->optional('personalDetails.email'),
            'is_sole_trader' => $request->validated('personalDetails.isSoleTrader', false) ?? false,
        ]);
    }

    public static function fromUpdateBusinessDetailsRequest(
        UpdateBusinessDetailsRequest $request,
    ): self {
        return static::defaultOptional([
            'abn' => $request->optional('abn'),
            'abn_registration_date' => $request->optional(
                'abnRegistrationDate',
                fn () => $request->localDate('abnRegistrationDate'),
            ),
            'gst_registration_date' => $request->optional(
                'gstRegistrationDate',
                fn () => $request->localDate('gstRegistrationDate'),
            ),
            'anzsic_code' => $request->optional(
                'anzsicCode',
                fn ($value) => AnzsicDescription::tryFromNull($value)?->toCode()
            ),
        ]);
    }
}
