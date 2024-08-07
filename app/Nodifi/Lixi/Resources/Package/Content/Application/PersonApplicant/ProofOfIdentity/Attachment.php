<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Attachment extends LixiDataTransferObject
{
    public ?string $x_Attachment;

    public function references(): array
    {
        return [
            'x_Attachment',
        ];
    }
}
