<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Enum\Polar;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EquityRelease extends FlexibleDataTransferObject
{
    public ?Polar $protectedEquity;

    public ?float $protectedEquityPercentage;
}
