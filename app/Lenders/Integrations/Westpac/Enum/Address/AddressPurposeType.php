<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Address;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum AddressPurposeType: string implements HasLabel
{
    use Labellable;

    case Residential = 'Residential';

    case Business = 'Business';

    case Registered = 'Registered';

    case Mailing = 'Mailing';

    public function label(): string
    {
        return match ($this) {
            static::Residential => 'Residential',
            static::Business => 'Business',
            static::Registered => 'Registered',
            static::Mailing => 'Mailing',
            default => $this->value
        };
    }
}
