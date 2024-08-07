<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
