<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Address;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum BusinessPremisesStatus: string implements HasLabel
{
    use Labellable;

    case Leased = 'Leased';

    case Own = 'Own';

    case RunFromHome = 'RunFromHome';

    public function label(): string
    {
        return match ($this) {
            static::Leased => 'Leased',
            static::Own => 'Own',
            static::RunFromHome => 'Run from home',
            default => $this->value
        };
    }
}
