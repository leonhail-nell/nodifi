<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\LixiDataTransferObject;

class TransformMetadata extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\TransformMetadata\Identifier[]|null */
    public ?array $identifier;
}
