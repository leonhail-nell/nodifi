<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use Spatie\LaravelData\Data;

abstract class Organisation extends Data
{
    public ?string $organisationName;
}
