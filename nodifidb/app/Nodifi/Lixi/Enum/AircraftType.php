<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self engine()
 * @method static self fixedWingCylinder()
 * @method static self fixedWingJet()
 * @method static self fixedWingTurboProp()
 * @method static self helicopter()
 * @method static self other()
 * @method static self ultraLight()
 *
 * @method static bool isEngine(int|string $value = null)
 * @method static bool isFixedWingCylinder(int|string $value = null)
 * @method static bool isFixedWingJet(int|string $value = null)
 * @method static bool isFixedWingTurboProp(int|string $value = null)
 * @method static bool isHelicopter(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isUltraLight(int|string $value = null)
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
