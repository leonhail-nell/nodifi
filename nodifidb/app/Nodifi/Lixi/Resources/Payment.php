<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Payment extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?float $amount;

    public ?DateTimeImmutable $date;

    public ?float $GSTAmount;

    public ?float $stampDutyAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
        ]));
    }
}
