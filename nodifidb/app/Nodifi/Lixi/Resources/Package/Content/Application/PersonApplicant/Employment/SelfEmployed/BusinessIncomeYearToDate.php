<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate\Addback;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate\ForeignSourcedIncome;
use Carbon\CarbonImmutable;

class BusinessIncomeYearToDate extends LixiDataTransferObject implements Income
{
    use ParsesDates;

    public ?Addback $addback;

    public ?CarbonImmutable $endDate;

    public ?ForeignSourcedIncome $foreignSourcedIncome;

    public ?YesNo $hasForeignSourcedIncome;

    /** @var float|int|null */
    public $profitAfterTax;

    /** @var float|int|null */
    public $profitBeforeTax;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'hasForeignSourcedIncome' => YesNo::tryFrom(data_get($parameters, 'hasForeignSourcedIncome')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function endDate(): ?CarbonImmutable
    {
        return $this->endDate;
    }

    public function profitBeforeTax()
    {
        return $this->profitBeforeTax;
    }

    public function startDate(): ?CarbonImmutable
    {
        return $this->startDate;
    }
}
