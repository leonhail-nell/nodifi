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
            self::Residential => 'Residential',
            self::Business => 'Business',
            self::Registered => 'Registered',
            self::Mailing => 'Mailing',
            default => $this->value
        };
    }
}
