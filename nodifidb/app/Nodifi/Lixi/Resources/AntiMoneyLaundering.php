<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\RiskRating;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AntiMoneyLaundering extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?RiskRating $riskRating;
}
