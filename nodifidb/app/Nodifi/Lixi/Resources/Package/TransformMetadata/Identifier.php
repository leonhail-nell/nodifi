<?php

namespace App\Nodifi\Lixi\Resources\Package\TransformMetadata;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Identifier extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $attributeName;

    public ?string $externalID;

    public ?string $x_Context;
}
