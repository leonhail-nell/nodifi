<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ATOIncomeStatement extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?DateTimeImmutable $endDate;

    /** @var float|int|null */
    public $grossIncome;

    public ?DateTimeImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
