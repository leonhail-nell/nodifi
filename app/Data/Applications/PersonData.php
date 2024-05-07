<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\SumOfExpenses;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?KindData $parentPartKind,
        public string $fullname,
        public string $firstname,
        public string $lastname,
        public string $mobileNumber,
        public string $otherNumber,
        public string $email,
        public ?DateTimeImmutable $dateOfBirth,
        public ?Gender $gender,
        public ?MaritalStatus $maritalStatus,
        public ?int $numberOfDependants,
        public string $ageOfDependants,
        public string $primaryCountryOfCitizenship,
        public string $secondaryCountryOfCitizenship,
        public string $visa,
        public ?DateTimeImmutable $visaExpiry,
        public string $driversLicenceNumber,
        public string $driversLicenceCardNumber,
        public string $driversLicenceState,
        public ?DateTimeImmutable $driversLicenceExpiry,
        public string $medicareNumber,
        public ?int $medicarePositionOnCard,
        public ?DateTimeImmutable $medicareExpiry,
        public ?MedicareColourOfCard $medicareColourOfCard,
        public string $passportNumber,
        public ?Country $passportCountryOfIssue,
        public ?DateTimeImmutable $passportExpiry,
        public string $creditStatus,
        public int $comprehensiveCreditScore,
        public string $previousBankrupt,
        public string $bankruptcyStatus,
        public ?DateTimeImmutable $bankruptcyDeclaredDate,
        public ?DateTimeImmutable $bankruptcyDischargeDate,
        public int $totalOccupancyTerm,
        public int $totalEmploymentTerm,
        public MoneyData $totalMonthlyIncome,
        public MoneyData $totalAssetValue,
        public MoneyData $totalBorrowed,
        public MoneyData $totalOwing,
        public MoneyData $totalMonthlyExpenses,
        public MoneyData $totalRevenue,
        public MoneyData $totalDepreciation,
        public MoneyData $totalProfitBeforeTax,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        $incomes = $person->incomes()->get();
        $assets = $person->assets()->get();
        $liabilities = $person->liabilities()->get();
        $expenses = $person->expenses()->get();
        $occupancies = $person->occupancies()->get();

        return new static(
            $person->id,
            KindData::tryFrom($person->kind),
            KindData::tryFrom($person->parentParts()?->first()?->kind),
            $person->fullname() ?: '',
            $person->first_name ?: '',
            $person->last_name ?: '',
            $person->mobile_phone ?: '',
            $person->other_phone ?: '',
            $person->email ?: '',
            $person->date_of_birth ?: null,
            Gender::tryFrom($person->gender),
            MaritalStatus::tryFrom($person->marital_status),
            $person->number_of_dependants ?: null,
            $person->age_of_dependants ?: '',
            $person->primary_country_of_citizenship ?: '',
            $person->secondary_country_of_citizenship ?: '',
            $person->visa ?: '',
            $person->visa_expiry_date ?: null,
            $person->drivers_licence_number ?: '',
            $person->drivers_licence_card_number ?: '',
            $person->drivers_licence_state ?: '',
            $person->drivers_licence_expiry ?: null,
            $person->medicare_number ?: '',
            $person->medicare_position_on_card ?: null,
            $person->medicare_expiry ?: null,
            MedicareColourOfCard::tryFrom($person->medicare_colour_of_card),
            $person->passport_number ?: '',
            $person->passport_country_of_issue ?: null,
            $person->passport_expiry ?: null,
            $person->credit_status ?: '',
            $person->comprehensive_credit_score ?: 0,
            $person->previous_bankrupt ?: '',
            $person->bankruptcy_status?->value ?: '',
            $person->bankruptcy_declared_date ?: null,
            $person->bankruptcy_discharge_date ?: null,
            $occupancies->sum('estimated_term_in_months'),
            $incomes->sum('estimated_term_in_months'),
            MoneyData::from($incomes->sum('net_monthly_amount')),
            MoneyData::from($assets->sum('asset_value')),
            MoneyData::from(
                Money::make($liabilities->sum('amount_financed'))
                    ->plus(Money::make($liabilities->sum('credit_limit')))
            ),
            MoneyData::from($liabilities->sum('amount_owing')),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyHouseholdExpenses()),
            MoneyData::from($incomes->sum('revenue')),
            MoneyData::from($incomes->sum('depreciation')),
            MoneyData::from($incomes->sum('profit_before_tax_annual')),
        );
    }
}
