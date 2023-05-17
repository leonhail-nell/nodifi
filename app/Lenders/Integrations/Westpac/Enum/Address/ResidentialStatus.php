<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Address;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum ResidentialStatus: string implements HasLabel
{
    use Labellable;

    case OwnsOutright = 'OwnsOutright';

    case Mortgage = 'Mortgage';

    case Rent = 'Rent';

    case LivesWithParents = 'LivesWithParents';

    case LivesWithRelatives = 'LivesWithRelatives';

    case Other = 'Other';

    case Unknown = 'Unknown';

    public function label(): string
    {
        return match ($this) {
            static::OwnsOutright => 'Owns outright',
            static::Mortgage => 'Mortgage/Buy',
            static::Rent => 'Rent/Board',
            static::LivesWithParents => 'Lives with Parents',
            static::LivesWithRelatives => 'Lives with Relatives',
            static::Other => 'Other',
            static::Unknown => 'Unknown',
            default => $this->value
        };
    }
}
