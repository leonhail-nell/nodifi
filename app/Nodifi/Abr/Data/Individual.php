<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use Spatie\LaravelData\Data;

abstract class Individual extends Data
{
    public ?string $fullName;

    public ?string $givenName;

    public ?string $otherGivenName;

    public ?string $familyName;
}
