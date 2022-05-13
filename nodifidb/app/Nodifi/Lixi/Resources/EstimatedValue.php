<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EstimatedValue extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Valuer;

    public ?float $value;

    public ?DateTimeImmutable $valuedDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }
}
