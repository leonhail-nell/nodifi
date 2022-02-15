<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntityRole extends FlexibleDataTransferObject
{
    public ?string $role;

    public ?string $entity;

    public ?string $source;
}
