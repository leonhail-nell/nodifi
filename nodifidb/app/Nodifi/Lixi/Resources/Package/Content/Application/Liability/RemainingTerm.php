<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\LoanTermUnits;

class RemainingTerm extends LixiDataTransferObject
{
    public ?int $duration;

    public ?LoanTermUnits $units;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'units' => LoanTermUnits::tryFrom(data_get($parameters, 'units')),
        ]));
    }
}
