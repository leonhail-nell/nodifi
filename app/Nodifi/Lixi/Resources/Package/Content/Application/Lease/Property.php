<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Lease;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Property extends LixiDataTransferObject
{
    public ?string $x_Property;

    public function references(): array
    {
        return [
            'x_Property',
        ];
    }
}
