<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Doors: string implements HasLabel
{
    use Labellable;

    case Two = '2';

    case Three = '3';

    case Four = '4';

    case Five = '5';
}
