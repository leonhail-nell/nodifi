<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\AdditionalSecurity;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Rank: string implements HasLabel
{
    use Labellable;

    case First = 'First';

    case Second = 'Second';

    case Third = 'Third';
}
