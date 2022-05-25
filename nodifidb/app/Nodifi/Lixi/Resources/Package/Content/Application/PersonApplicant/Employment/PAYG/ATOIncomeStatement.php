<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class ATOIncomeStatement extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?CarbonImmutable $endDate;

    /** @var float|int|null */
    public $grossIncome;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
