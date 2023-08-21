<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Money3\Enum\EmploymentStatus;
use App\Lenders\Integrations\Money3\Enum\IndustryType;
use App\Lenders\Integrations\Money3\Enum\Occupation;
use App\Lenders\Integrations\Money3\Enum\ProfitType;
use App\Lenders\Integrations\Money3\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\StreetType;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Employment extends DataTransferObject
{
    public ?string $addressFloorNumber;

    public ?string $addressPostcode;

    public ?string $addressPropertyName;

    public ?State $addressState;

    public ?string $addressStreetName;

    public ?string $addressStreetNumber;

    public ?StreetType $addressStreetType;

    public ?string $addressSuburb;

    public ?string $addressSuiteNumber;

    public ?string $addressUnit;

    public ?string $contactPerson;

    public ?Stringable $contactPhone;

    public ?string $employerAbn;

    public string $employerName;

    public EmploymentStatus $employmentStatus;

    public ?CarbonInterface $endDate;

    public ?int $hoursPerWeek;

    public string $id;

    public ?bool $isCurrentEmployment;

    public ?bool $isOnProbation;

    public ?bool $isPrimaryEmployment;

    public ?string $jobTitle;

    public ?string $note;

    public Occupation $occupation;

    public ?string $seACN;

    public ?Money $seCurrentProfit;

    public ?CarbonInterface $seCurrentYear;

    public ?string $seIncomeDetails;

    public ?IndustryType $seIndustryType;

    public ?Money $sePreviousProfit;

    public ?CarbonInterface $sePreviousYear;

    public ?ProfitType $seProfitType;

    public int $serviceMonth;

    public int $serviceYear;

    public ?int $seServiceMonth;

    public ?int $seServiceYear;

    public ?string $seTradingName;

    public ?CarbonInterface $startDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressState' => State::tryFrom($parameters['addressState']),
            'addressStreetType' => StreetType::tryFrom($parameters['addressStreetType']),
            'contactPhone' => Str::of($parameters['contactPhone'])->toAustralianPhoneNumber(),
            'employmentStatus' => EmploymentStatus::from($parameters['employmentStatus']),
            'endDate' => Date::parse($parameters['endDate']),
            'occupation' => Occupation::from($parameters['occupation']),
            'seIndustryType' => IndustryType::tryFrom($parameters['seIndustryType']),
            'seProfitType' => ProfitType::tryFrom($parameters['seProfitType']),
            'startDate' => Date::parse($parameters['startDate']),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new self([
            'id' => '{'.$income->external_identifier.'}',
            'employerName' => $income->entityName(),
            'occupation' => $jobTitle = Occupation::from($income->lender->money3->occupation),
            'employmentStatus' => EmploymentStatus::fromNodifi($income->employment_job_status),
            'serviceYear' => $income->years,
            'serviceMonth' => $income->months,
            'contactPhone' => $income->contact_person_direct_mobile,
            'contactPerson' => $income->employment_contact_person,
            'jobTitle' => (string) $jobTitle,
            'startDate' => $income->start_date,
            'endDate' => $income->end_date,
            'isCurrentEmployment' => $income->isCurrent(),
            'isPrimaryEmployment' => $income->isCurrent(),
            'isOnProbation' => filter_var($income->employment_on_probation, FILTER_VALIDATE_BOOLEAN),
            'employerAbn' => $income->abn,
            'addressStreetNumber' => $income->address?->street_number,
            'addressStreetName' => $income->address?->street_name,
            'addressStreetType' => $income->address?->street_type,
            'addressSuburb' => $income->address?->suburb,
            'addressState' => State::tryFrom($income->address?->state),
            'addressPostcode' => $income->address?->postcode,
            'seIndustryType' => Industrytype::tryFrom($income->lender->money3->industry),
            'seTradingName' => $income->businesses->first->isPrimaryBusiness()?->registered_business_name,
            'seServiceYear' => $income->businesses->first->isPrimaryBusiness()?->yearsActive,
            'seServiceMonth' => $income->businesses->first->isPrimaryBusiness()?->monthsActivce,
            'seACN' => $income->businesses->first->isPrimaryBusiness()?->acn_number,
            'seProfitType' => $income->isSelfEmployed()
                    ? ProfitType::net()
                    : null,
        ]);
    }

    public static function fromPerson(Person $person): array
    {
        return $person
            ->incomes
            ->sortByDesc('start_date')
            ->filter->isPAYGEmployment()
            ->map(fn (Income $income) => self::fromModel($income))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'endDate',
            'hoursPerWeek',
            'isCurrentEmployment',
            'isOnProbation',
            'isPrimaryEmployment',
            'serviceMonth',
            'serviceYear',
            'seServiceMonth',
            'seServiceYear',
            'startDate',
        ]), [
            'endDate' => $this->endDate->format('Y-m-d'),
            'startDate' => $this->startDate->format('Y-m-d'),
        ]);
    }
}
