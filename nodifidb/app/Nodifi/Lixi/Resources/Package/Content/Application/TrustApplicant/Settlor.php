<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Settlor extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Settlor;

    public function references(): array
    {
        return [
            'x_Settlor',
        ];
    }
}
