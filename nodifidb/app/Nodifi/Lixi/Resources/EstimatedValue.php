<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\EstimateBasis;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EstimatedValue extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?float $balloonRVAmount;

    public ?EstimateBasis $estimateBasis;

    public ?float $value;

    public ?DateTimeImmutable $valuedDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'estimateBasis' => EstimateBasis::tryFrom(data_get($parameters, 'estimateBasis')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }
}
