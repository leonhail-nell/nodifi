<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee;

use App\Nodifi\Lixi\Enum\CalculationBasis;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Percentage extends LixiDataTransferObject
{
    public ?CalculationBasis $calculationBasis;

    /** @var float|int|null */
    public $rate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'calculationBasis' => CalculationBasis::tryFrom(data_get($parameters, 'calculationBasis')),
        ]));
    }
}
