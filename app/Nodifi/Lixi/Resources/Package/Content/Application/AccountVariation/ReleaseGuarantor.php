<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;

class ReleaseGuarantor extends LixiDataTransferObject
{
    public ?string $x_Guarantor;

    public function references(): array
    {
        return [
            'x_Guarantor',
        ];
    }
}
