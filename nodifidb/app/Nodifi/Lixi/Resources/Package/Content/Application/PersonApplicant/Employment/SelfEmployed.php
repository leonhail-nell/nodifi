<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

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
use App\Nodifi\Lixi\Resources\Contracts\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrevious;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrior;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeRecent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\DeclaredIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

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

    public ?CarbonImmutable $endDate;

    public ?FinancialAnalysis $financialAnalysis;

    public ?IncomeDocumentationType $incomeDocumentationType;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?string $occupation;

    public ?AbsOccupationCode $occupationCode;

    public ?CarbonImmutable $startDate;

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
            ->map(fn (BusinessIncome $income) => [
                'references' => [
                    'employer_id' => $this->x_Employer,
                ],
                'kind_id' => IncomeKind::selfEmployed()->value,
                'employment_job_status' => EmploymentJobStatus::selfEmployedSoleTrader()->value,
                'income_situation' => optional($income->situation())->__toString(),
                'reporting_period' => optional($income->reportingPeriod())->__toString(),
                'gross_annual_income' => $income->profitBeforeTax(),
                'income_period' => Frequency::annual()->value,
                'start_date' => optional($income->startDate())->toDateString(),
                'end_date' => optional($income->endDate())->toDateString(),
            ])
            ->toArray();
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome>
     */
    public function income(): Collection
    {
        return collect($this->businessIncome)
            ->when($this->businessIncomeYearToDate, fn (Collection $c) => $c->push($this->businessIncomeYearToDate))
            ->when($this->businessIncomeRecent, fn (Collection $c) => $c->push($this->businessIncomeRecent))
            ->when($this->businessIncomePrevious, fn (Collection $c) => $c->push($this->businessIncomePrevious))
            ->when($this->businessIncomePrior, fn (Collection $c) => $c->push($this->businessIncomePrior))
            ->map(fn (Income $income): BusinessIncome => new BusinessIncome([
                '@StartDate' => $income->startDate(),
                '@EndDate' => $income->endDate(),
                '@ProfitBeforeTax' => $income->profitBeforeTax(),
            ]))
            ->unique('startDate')
            ->sortByDesc(fn (BusinessIncome $income) => $income->startDate);
    }

    public function currentIncome(): ?BusinessIncome
    {
        return $this->income()->first(fn (BusinessIncome $income) => $income->isCurrent());
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome>
     */
    public function previousIncome(): Collection
    {
        return $this->income()->filter->isPrevious();
    }

    public function references(): array
    {
        return [
            'x_Accountant',
            'x_Employer',
        ];
    }
}
