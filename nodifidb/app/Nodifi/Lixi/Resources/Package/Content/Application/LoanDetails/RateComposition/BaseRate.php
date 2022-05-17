<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BaseRate extends FlexibleDataTransferObject
{
    public ?float $rate;

    public ?string $code;

    public ?string $name;
}
