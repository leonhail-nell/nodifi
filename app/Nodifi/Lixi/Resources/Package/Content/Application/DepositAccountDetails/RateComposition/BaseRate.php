<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\RateComposition;

use App\Nodifi\Lixi\LixiDataTransferObject;

class BaseRate extends LixiDataTransferObject
{
    public ?string $code;

    public ?string $name;

    /** @var float|int|null */
    public $rate;
}
