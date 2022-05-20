<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Will extends LixiDataTransferObject
{
    public ?string $x_Executor;

    public ?string $x_WillHeldBy;
}
