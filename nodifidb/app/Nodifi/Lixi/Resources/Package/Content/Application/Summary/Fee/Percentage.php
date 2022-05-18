<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee;

use App\Nodifi\Lixi\Enum\CalculationBasis;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Percentage extends FlexibleDataTransferObject
{
    public ?CalculationBasis $calculationBasis;

    /** @var float|int|null */
    public $rate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'calculationBasis' => CalculationBasis::tryFrom(data_get($parameters, 'calculationBasis')),
        ]));
    }
}
