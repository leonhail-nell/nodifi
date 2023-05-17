<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum State: string implements HasLabel
{
    use Labellable;

    case NSW = 'NSW';

    case VIC = 'VIC';

    case QLD = 'QLD';

    case WA = 'WA';

    case SA = 'SA';

    case TAS = 'TAS';

    case ACT = 'ACT';

    case NT = 'NT';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            static::NSW => 'NSW',
            static::VIC => 'VIC',
            static::QLD => 'QLD',
            static::WA => 'WA',
            static::SA => 'SA',
            static::TAS => 'TAS',
            static::ACT => 'ACT',
            static::NT => 'NT',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
