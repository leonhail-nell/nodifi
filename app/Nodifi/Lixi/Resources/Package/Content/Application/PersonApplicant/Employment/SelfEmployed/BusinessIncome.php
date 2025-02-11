<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ProofCodeSelfEmployed;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome\Addback;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome\ForeignSourcedIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome\NonRecurringIncome;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class BusinessIncome extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?Addback $addback;

    public ?CarbonInterface $endDate;

    public ?ForeignSourcedIncome $foreignSourcedIncome;

    public ?YesNo $hasForeignSourcedIncome;

    public ?YesNo $incomeGreaterThanPreviousYear;

    public ?NonRecurringIncome $nonRecurringIncome;

    /** @var float|int|null */
    public $profitAfterTax;

    /** @var float|int|null */
    public $profitBeforeTax;

    public ?YesNo $profitToBeUsedInServicing;

    public ?ProofCodeSelfEmployed $proofCode;

    public ?YesNo $proofSighted;

    public ?CarbonInterface $startDate;

    public ?YesNo $taxOfficeAssessments;

    public ?string $x_Accountant;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'hasForeignSourcedIncome' => YesNo::tryFrom(data_get($parameters, 'hasForeignSourcedIncome')),
            'incomeGreaterThanPreviousYear' => YesNo::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'profitToBeUsedInServicing' => YesNo::tryFrom(data_get($parameters, 'profitToBeUsedInServicing')),
            'proofCode' => ProofCodeSelfEmployed::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'end_date' => $this->endDate?->toDateString(),
            'gross_annual_income' => $this->profitBeforeTax,
            'income_situation' => (string) $this->situation(),
            'reporting_period' => (string) $this->reportingPeriod(),
            'start_date' => $this->startDate?->toDateString(),
        ];
    }

    public function isCurrent(): bool
    {
        if (is_null($this->endDate)) {
            return true;
        }

        return Date::now()->between($this->startDate ?: Date::now(), $this->endDate->endOfDay());
    }

    public function isPrevious(): bool
    {
        if (is_null($this->endDate)) {
            return false;
        }

        return $this->endDate->endOfDay()->isPast();
    }

    public function reportingPeriod(): ?ReportingPeriod
    {
        if ($this->isCurrent()) {
            return ReportingPeriod::currentFYYTD();
        }

        if ($this->isPrevious()) {
            return ReportingPeriod::previousFY();
        }

        return null;
    }

    public function situation(): ?IncomeSituation
    {
        if ($this->isCurrent()) {
            return IncomeSituation::current();
        }

        if ($this->isPrevious()) {
            return IncomeSituation::previous();
        }

        return null;
    }

    public function references(): array
    {
        return [
            'x_Accountant',
        ];
    }
}
