<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use ArchTech\Enums\Values;

enum Transmission: string
{
    use Values;

    case Automatic = 'Automatic';

    case CVT = 'CVT';

    case Manual = 'Manual';
}
