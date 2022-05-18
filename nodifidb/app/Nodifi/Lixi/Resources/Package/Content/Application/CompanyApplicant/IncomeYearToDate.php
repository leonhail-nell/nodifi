<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate\Addback;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IncomeYearToDate extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?Addback $addback;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var float|int|null */
    public $companyProfitAfterTax;

    /** @var float|int|null */
    public $companyProfitBeforeTax;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
