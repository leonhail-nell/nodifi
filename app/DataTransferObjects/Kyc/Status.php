<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Kyc;

use Spatie\DataTransferObject\DataTransferObject;

class Status extends DataTransferObject
{
    public string $source;

    public string $value;
}
