<?php

declare(strict_types=1);

namespace App\Documents\Enums;

use ArchTech\Enums\Values;

enum Aggregator: string
{
    use Values;

    case Nodifi = 'nodifi';

    case LMG = 'lmg';
}
