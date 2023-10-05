<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use Spatie\LaravelData\Data;

abstract class Address extends Data
{
    public ?string $stateCode;

    public ?string $postcode;
}
