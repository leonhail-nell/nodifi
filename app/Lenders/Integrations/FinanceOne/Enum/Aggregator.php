<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use ArchTech\Enums\Options;
use ArchTech\Enums\Values;

enum Aggregator: string
{
    use Options;
    use Values;

    case Nodifi = 'nodifi';

    case LMG = 'lmg';

    case Plan = 'plan';

    case Choice = 'choice';

    case Fast = 'fast';

    case BYOB = 'byob';
}
