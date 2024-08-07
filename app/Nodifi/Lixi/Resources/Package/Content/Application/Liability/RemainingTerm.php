<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Enum\LoanTermUnits;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RemainingTerm extends LixiDataTransferObject
{
    public ?int $duration;

    public ?LoanTermUnits $units;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'units' => LoanTermUnits::tryFrom(data_get($parameters, 'units')),
        ]));
    }
}
