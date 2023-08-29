<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Aircraft;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;

enum SubFinancedGoodType: string implements HasLabel, SubFinancedGoodTypeContract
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
            self::Engine => 'Engine',
            self::FixedWingCylinder => 'Fixed Wing - Cylinder',
            self::FixedWingJet => 'Fixed Wing - Jet',
            self::FixedWingTurboProp => 'Fixed Wing - Turbo Prop',
            self::Helicopter => 'Helicopter',
            self::UltraLight => 'Ultra Light',
            self::OtherAircraft => 'Other',
            default => $this->value
        };
    }
}
