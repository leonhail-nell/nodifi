<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Employment extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?PAYG $PAYG;

    public ?ForeignEmployed $foreignEmployed;

    public ?NotEmployed $notEmployed;

    public ?SelfEmployed $selfEmployed;
}
