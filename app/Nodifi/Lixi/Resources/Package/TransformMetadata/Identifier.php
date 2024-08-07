<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\TransformMetadata;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Identifier extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $attributeName;

    public ?string $externalID;

    public ?string $x_Context;

    public function references(): array
    {
        return [
            'x_Context',
        ];
    }
}
