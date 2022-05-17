<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\IncomeYearToDate\Addback;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IncomeYearToDate extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?Addback $addback;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?float $profitAfterTax;

    public ?float $profitBeforeTax;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
