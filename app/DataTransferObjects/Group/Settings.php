<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Group;

use Spatie\DataTransferObject\DataTransferObject;

class Settings extends DataTransferObject
{
    public ?string $logo_path;

    public ?string $primary_colour;

    public ?string $secondary_colour;

    public ?string $tertiary_colour;

    public ?array $topSixLenders;
}
