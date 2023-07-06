<?php

declare(strict_types=1);

namespace App\Box\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

class Signer extends DataTransferObject
{
    use Makeable;

    public string $email;
}
