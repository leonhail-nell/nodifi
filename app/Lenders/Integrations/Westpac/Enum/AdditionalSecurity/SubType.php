<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\AdditionalSecurity;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubType: string implements HasLabel
{
    use Labellable;

    case FixedAndFloatingCharge = 'FixedAndFloatingCharge';

    case GeneralSecurityAgreement = 'GeneralSecurityAgreement';

    public function label(): string
    {
        return match ($this) {
            self::FixedAndFloatingCharge => 'Fixed and Floating Charge',
            self::GeneralSecurityAgreement => 'General Security Agreement',
            default => $this->value
        };
    }
}
