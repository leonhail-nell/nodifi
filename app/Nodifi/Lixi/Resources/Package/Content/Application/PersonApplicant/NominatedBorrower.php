<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;

class NominatedBorrower extends LixiDataTransferObject
{
    public ?string $x_Nominee;

    public function references(): array
    {
        return [
            'x_Nominee',
        ];
    }
}
