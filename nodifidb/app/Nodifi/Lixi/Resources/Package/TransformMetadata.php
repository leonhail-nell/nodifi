<?php

namespace App\Nodifi\Lixi\Resources\Package;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TransformMetadata extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\TransformMetadata\Identifier[]|null */
    public ?array $identifier;
}
