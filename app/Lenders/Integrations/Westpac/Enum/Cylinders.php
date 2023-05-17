<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Cylinders: string implements HasLabel
{
    use Labellable;

    case Four = '4';

    case Six = '6';

    case Eight = '8';
}
