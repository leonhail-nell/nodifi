<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum EntityType: string implements HasLabel
{
    use Labellable;

    case Government = 'Government';

    case Organisation = 'Organisation';
}
