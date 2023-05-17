<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Sex: string implements HasLabel
{
    use Labellable;

    case Male = 'Male';

    case Female = 'Female';
}
