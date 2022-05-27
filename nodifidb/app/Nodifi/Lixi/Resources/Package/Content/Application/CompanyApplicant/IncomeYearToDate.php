<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate\Addback;
use Carbon\CarbonImmutable;

class IncomeYearToDate extends LixiDataTransferObject implements Income
{
    use ParsesDates;

    public ?Addback $addback;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var float|int|null */
    public $companyProfitAfterTax;

    /** @var float|int|null */
    public $companyProfitBeforeTax;

    public ?CarbonImmutable $endDate;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function endDate(): ?CarbonImmutable
    {
        return $this->endDate;
    }

    /** @return float|int|null */
    public function profitBeforeTax()
    {
        return $this->companyProfitBeforeTax;
    }

    public function startDate(): ?CarbonImmutable
    {
        return $this->startDate;
    }
}
