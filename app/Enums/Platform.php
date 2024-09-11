<?php

declare(strict_types=1);

namespace App\Enums;

use ArchTech\Enums\Options;

enum Platform: string
{
    use Options;

    case Afx = 'Asset Finance Exchange';

    case Nodifi = 'Nodifi';
}
