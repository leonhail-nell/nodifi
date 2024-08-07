<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Will extends LixiDataTransferObject
{
    public ?string $x_Executor;

    public ?string $x_WillHeldBy;

    public function references(): array
    {
        return [
            'x_Executor',
            'x_WillHeldBy',
        ];
    }
}
