<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Enum\VaryOnValuation;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Amount extends FlexibleDataTransferObject
{
    public ?VaryOnValuation $varyOnValuation;

    public ?float $calculateAsPercentage;

    public ?float $cashReserve;

    public ?float $instalmentsAmount;

    public ?float $lumpSum;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'varyOnValuation' => VaryOnValuation::tryFrom(data_get($parameters, 'varyOnValuation')),
        ]));
    }
}
