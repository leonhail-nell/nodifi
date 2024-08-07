<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Settlement;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
