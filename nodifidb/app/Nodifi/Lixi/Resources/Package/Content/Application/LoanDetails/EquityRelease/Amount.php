<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Enum\VaryOnValuation;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Amount extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $calculateAsPercentage;

    /** @var float|int|null */
    public $cashReserve;

    /** @var float|int|null */
    public $instalmentsAmount;

    /** @var float|int|null */
    public $lumpSum;

    public ?VaryOnValuation $varyOnValuation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'varyOnValuation' => VaryOnValuation::tryFrom(data_get($parameters, 'varyOnValuation')),
        ]));
    }
}
