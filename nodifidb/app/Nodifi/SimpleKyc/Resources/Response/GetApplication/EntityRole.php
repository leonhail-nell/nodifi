<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class EntityRole extends DataTransferObject
{
    public ?string $role;

    public ?string $entity;

    public ?string $source;
}
