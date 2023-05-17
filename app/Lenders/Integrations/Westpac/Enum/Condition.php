<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Condition: string implements HasLabel
{
    use Labellable;

    case New = 'New';

    case Used = 'Used';

    case Demo = 'Demo';
}
