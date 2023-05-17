<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\AdditionalSecurity;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Status: string implements HasLabel
{
    use Labellable;

    case Offered = 'Offered';

    case Existing = 'Existing';
}
