<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\TrustApplicant;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum TrustType: string implements HasLabel
{
    use Labellable;

    case DiscretionaryTrust = 'DiscretionaryTrust';

    case BareTrust = 'BareTrust';

    case SuperannuationTrust = 'SuperannuationTrust';

    case Other = 'Other';

    case UnitTrust = 'UnitTrust';

    public function label(): string
    {
        return match ($this) {
            static::DiscretionaryTrust => 'Discretionary Trust',
            static::BareTrust => 'Bare Trust',
            static::SuperannuationTrust => 'Superannuation Trust',
            static::UnitTrust => 'Unit Trust',
            default => $this->value
        };
    }
}
