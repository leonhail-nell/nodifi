<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self central()
 * @method static self deviation()
 * @method static self east()
 * @method static self extension()
 * @method static self inner()
 * @method static self lower()
 * @method static self mall()
 * @method static self north()
 * @method static self northEast()
 * @method static self northWest()
 * @method static self off()
 * @method static self on()
 * @method static self outer()
 * @method static self overpass()
 * @method static self south()
 * @method static self southEast()
 * @method static self southWest()
 * @method static self upper()
 * @method static self west()
 *
 * @method static bool isCentral(int|string $value = null)
 * @method static bool isDeviation(int|string $value = null)
 * @method static bool isEast(int|string $value = null)
 * @method static bool isExtension(int|string $value = null)
 * @method static bool isInner(int|string $value = null)
 * @method static bool isLower(int|string $value = null)
 * @method static bool isMall(int|string $value = null)
 * @method static bool isNorth(int|string $value = null)
 * @method static bool isNorthEast(int|string $value = null)
 * @method static bool isNorthWest(int|string $value = null)
 * @method static bool isOff(int|string $value = null)
 * @method static bool isOn(int|string $value = null)
 * @method static bool isOuter(int|string $value = null)
 * @method static bool isOverpass(int|string $value = null)
 * @method static bool isSouth(int|string $value = null)
 * @method static bool isSouthEast(int|string $value = null)
 * @method static bool isSouthWest(int|string $value = null)
 * @method static bool isUpper(int|string $value = null)
 * @method static bool isWest(int|string $value = null)
 */
class StreetSuffix extends Enum
{
    protected static function values(): array
    {
        return [
            'central' => 'Central',
            'deviation' => 'Deviation',
            'east' => 'East',
            'extension' => 'Extension',
            'inner' => 'Inner',
            'lower' => 'Lower',
            'mall' => 'Mall',
            'north' => 'North',
            'northEast' => 'North East',
            'northWest' => 'North West',
            'off' => 'Off',
            'on' => 'On',
            'outer' => 'Outer',
            'overpass' => 'Overpass',
            'south' => 'South',
            'southEast' => 'South East',
            'southWest' => 'South West',
            'upper' => 'Upper',
            'west' => 'West',
        ];
    }
}
