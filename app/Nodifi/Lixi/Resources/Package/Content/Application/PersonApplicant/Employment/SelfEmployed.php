<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbsOccupationCode;
use App\Nodifi\Lixi\Enum\AnzscoOccupationCode;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\IncomeDocumentationType;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\SelfEmployedBasis;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrevious;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrior;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeRecent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\DeclaredIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class SelfEmployed extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    /** @var float|int|null */
    public $averageHoursPerWeek;

    public ?SelfEmployedBasis $basis;

    public ?Business $business;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome[]|null */
    public ?array $businessIncome;

    public ?BusinessIncomePrevious $businessIncomePrevious;

    public ?BusinessIncomePrior $businessIncomePrior;

    public ?BusinessIncomeRecent $businessIncomeRecent;

    public ?BusinessIncomeYearToDate $businessIncomeYearToDate;

    public ?DeclaredIncome $declaredIncome;

    public ?Duration $duration;

    public ?CarbonInterface $endDate;

    public ?FinancialAnalysis $financialAnalysis;

    public ?IncomeDocumentationType $incomeDocumentationType;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?string $occupation;

    public ?AbsOccupationCode $occupationCode;

    public ?int $serviceabilityCalculationYears;

    public ?CarbonInterface $startDate;

    public ?EmploymentStatus $status;

    public ?string $x_Accountant;

    public ?string $x_Employer;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ANZSCOOccupationCode' => AnzscoOccupationCode::tryFrom(data_get($parameters, 'ANZSCOOccupationCode')),
            'basis' => SelfEmployedBasis::tryFrom(data_get($parameters, 'basis')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeDocumentationType' => IncomeDocumentationType::tryFrom(data_get($parameters, 'incomeDocumentationType')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'occupationCode' => AbsOccupationCode::tryFrom(data_get($parameters, 'occupationCode')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }

    public function toNodifi(): array
    {
        return $this
            ->income()
            ->pipe(fn (Collection $incomes) => $incomes->when($incomes->isEmpty(), fn (Collection $i) => $i->push([
                'end_date' => $this->endDate?->toDateString(),
                'start_date' => $this->startDate?->toDateString(),
                'income_situation' => $this->status?->toNodifi(),
                'gross_annual_income' => 0,
                'reporting_period' => null,
            ])))
            ->map(fn ($income) => array_merge($income, [
                'employer_id' => $this->x_Employer,
                'kind_id' => IncomeKind::selfEmployed()->value,
                'employment_job_status' => EmploymentJobStatus::selfEmployedSoleTrader()->value,
                'income_period' => Frequency::annual()->value,
                // MyCRM maps the self-employed entitiy name in the business industry field. This will change
                // in the future when MyCRM sends a RelatedCompany record that corresponds with x_Employer.
                'business_name' => $this->business->industry,
            ]))
            ->toArray();
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, array-value>
     */
    public function income(): Collection
    {
        return collect($this->businessIncome)->map->toNodifi()
            ->when($this->businessIncomeYearToDate, fn (Collection $c) => $c->push($this->businessIncomeYearToDate->toNodifi()))
            ->when($this->businessIncomeRecent, fn (Collection $c) => $c->push($this->businessIncomeRecent->toNodifi()))
            ->when($this->businessIncomePrevious, fn (Collection $c) => $c->push($this->businessIncomePrevious->toNodifi()))
            ->when($this->businessIncomePrior, fn (Collection $c) => $c->push($this->businessIncomePrior->toNodifi()))
            ->map(fn ($income) => array_merge($income, [
                'incomeable_type' => Person::make()->getMorphClass(),
                'incomeable_id' => $this->uniqueID,
            ]))
            ->unique('start_date')
            ->sortByDesc('start_date');
    }

    public function currentIncome(): ?BusinessIncome
    {
        return new BusinessIncome($this->income()->first(fn ($income) => Date::now()->between(
            Date::parse(Arr::get($income, 'start_date')),
            Date::parse(Arr::get($income, 'end_date'))
        )));
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome>
     */
    public function previousIncome(): Collection
    {
        return $this
            ->income()
            ->filter(fn ($income) => ! is_null(Arr::get($income, 'end_date')) && Date::parse(Arr::get($income, 'start_date'))->isPast())
            ->map(fn ($income) => new BusinessIncome($income));
    }

    public function references(): array
    {
        return [
            'x_Accountant',
            'x_Employer',
        ];
    }
}
