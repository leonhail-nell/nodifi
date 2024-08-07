<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Liability extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Liability;

    public function references(): array
    {
        return [
            'x_Liability',
        ];
    }
}
