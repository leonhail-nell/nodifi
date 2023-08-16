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
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class PersonData extends Data
{
    public function __construct(
        public int $id,
        public KindData $kind,
        public ?KindData $parentPartKind,
        public string $fullname,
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
        #[DataCollectionOf(OccupancyData::class)]
        public DataCollection $occupancies,
        #[DataCollectionOf(IncomeData::class)]
        public DataCollection $incomes,

    ) {
    }

    public static function fromPerson(Person $person): PersonData
    {
        return new self(
            $person->id,
            KindData::from($person->kind),
            $person->parentParts()?->first()?->kind ? KindData::from($person->parentParts()->first()->kind) : null,
            $person->fullname() ?: '',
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
            MedicareColourOfCard::tryFrom($person->medicare_colour_of_card) ?: null,
            $person->passport_number ?: '',
            $person->passport_country_of_issue ?: null,
            $person->passport_expiry ?: null,
            $person->credit_status ?: '',
            $person->comprehensive_credit_score ?: 0,
            $person->previous_bankrupt ?: '',
            $person->bankruptcy_status ?: '',
            $person->bankruptcy_declared_date ?: null,
            $person->bankruptcy_discharge_date ?: null,
            $person->occupancies->sum('estimated_term_in_months'),
            $person->incomes->sum('estimated_term_in_months'),
            MoneyData::from($person->incomes->sum('net_monthly_amount')),
            OccupancyData::collection($person->occupancies),
            IncomeData::collection($person->incomes),
        );
    }
}
