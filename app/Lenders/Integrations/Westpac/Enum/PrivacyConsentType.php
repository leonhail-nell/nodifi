<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum PrivacyConsentType: string implements HasLabel
{
    use Labellable;

    case NotHeld = 'NotHeld';

    case Signed = 'Signed';

    case Electronic = 'Electronic';

    public function label(): string
    {
        return match ($this) {
            static::NotHeld => 'Not Held',
            static::Signed => 'Signed',
            static::Electronic => 'Electronic',
            default => $this->value
        };
    }
}
