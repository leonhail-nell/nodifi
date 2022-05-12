<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self engine()
 * @method static self fixedWingCylinder()
 * @method static self fixedWingJet()
 * @method static self fixedWingTurboProp()
 * @method static self helicopter()
 * @method static self other()
 * @method static self ultraLight()
 *
 * @method static self isEngine(int|string $value = null)
 * @method static self isFixedWingCylinder(int|string $value = null)
 * @method static self isFixedWingJet(int|string $value = null)
 * @method static self isFixedWingTurboProp(int|string $value = null)
 * @method static self isHelicopter(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isUltraLight(int|string $value = null)
 */
class AircraftType extends Enum
{
    protected static function values(): array
    {
        return [
            'engine' => 'Engine',
            'fixedWingCylinder' => 'Fixed Wing - Cylinder',
            'fixedWingJet' => 'Fixed Wing - Jet',
            'fixedWingTurboProp' => 'Fixed Wing - Turbo Prop',
            'helicopter' => 'Helicopter',
            'other' => 'Other',
            'ultraLight' => 'Ultra Light',
        ];
    }
}
