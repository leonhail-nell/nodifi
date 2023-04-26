<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Kyc;

use Spatie\DataTransferObject\DataTransferObject;

class Entity extends DataTransferObject
{
    public string $name;

    public string $type;
}
