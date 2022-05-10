<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Resources\PAYG;
use App\Nodifi\Lixi\Resources\SelfEmployed;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Employment extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?PAYG $PAYG;

    public ?SelfEmployed $selfEmployed;
}
