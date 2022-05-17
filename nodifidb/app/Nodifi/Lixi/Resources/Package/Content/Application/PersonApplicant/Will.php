<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Will extends FlexibleDataTransferObject
{
    public ?string $x_Executor;

    public ?string $x_WillHeldBy;
}
