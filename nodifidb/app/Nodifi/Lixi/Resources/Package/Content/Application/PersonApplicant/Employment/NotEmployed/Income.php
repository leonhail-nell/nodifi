<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    public ?float $amount;
}
