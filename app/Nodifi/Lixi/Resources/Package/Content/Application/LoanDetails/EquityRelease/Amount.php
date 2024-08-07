<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Enum\VaryOnValuation;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Amount extends LixiDataTransferObject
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
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'varyOnValuation' => VaryOnValuation::tryFrom(data_get($parameters, 'varyOnValuation')),
        ]));
    }
}
