<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Settlement;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Security extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Security;

    public function references(): array
    {
        return [
            'x_Security',
        ];
    }
}
