<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Addback extends FlexibleDataTransferObject
{
    public float $bonus;

    public float $salary;
}
