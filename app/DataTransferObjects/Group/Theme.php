<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Group;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

class Theme extends DataTransferObject
{
    use Makeable;

    public ?string $primary_colour;

    public ?string $secondary_colour;

    public ?string $tertiary_colour;

    public ?string $logo_path;
}
