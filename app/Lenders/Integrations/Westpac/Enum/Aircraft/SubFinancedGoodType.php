<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Aircraft;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Engine = 'Engine';

    case FixedWingCylinder = 'FixedWingCylinder';

    case FixedWingJet = 'FixedWingJet';

    case FixedWingTurboProp = 'FixedWingTurboProp';

    case Helicopter = 'Helicopter';

    case UltraLight = 'UltraLight';

    case OtherAircraft = 'OtherAircraft';

    public function label(): string
    {
        return match ($this) {
            static::Engine => 'Engine',
            static::FixedWingCylinder => 'Fixed Wing - Cylinder',
            static::FixedWingJet => 'Fixed Wing - Jet',
            static::FixedWingTurboProp => 'Fixed Wing - Turbo Prop',
            static::Helicopter => 'Helicopter',
            static::UltraLight => 'Ultra Light',
            static::OtherAircraft => 'Other',
            default => $this->value
        };
    }
}
