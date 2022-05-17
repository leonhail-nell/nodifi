<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RateComposition;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BaseRate extends FlexibleDataTransferObject
{
    public ?float $rate;

    public ?string $code;

    public ?string $name;
}
