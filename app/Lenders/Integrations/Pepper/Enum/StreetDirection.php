<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self central()
 * @method static self east()
 * @method static self extension()
 * @method static self lower()
 * @method static self north()
 * @method static self northEast()
 * @method static self northWest()
 * @method static self south()
 * @method static self southEast()
 * @method static self southWest()
 * @method static self upper()
 * @method static self west()
 * @method static bool isCentral(int|string $value = null)
 * @method static bool isEast(int|string $value = null)
 * @method static bool isExtension(int|string $value = null)
 * @method static bool isLower(int|string $value = null)
 * @method static bool isNorth(int|string $value = null)
 * @method static bool isNorthEast(int|string $value = null)
 * @method static bool isNorthWest(int|string $value = null)
 * @method static bool isSouth(int|string $value = null)
 * @method static bool isSouthEast(int|string $value = null)
 * @method static bool isSouthWest(int|string $value = null)
 * @method static bool isUpper(int|string $value = null)
 * @method static bool isWest(int|string $value = null)
 */
class StreetDirection extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'central' => 'Central',
            'east' => 'East',
            'extension' => 'Extension',
            'lower' => 'Lower',
            'north' => 'North',
            'northEast' => 'North East',
            'northWest' => 'North West',
            'south' => 'South',
            'southEast' => 'South East',
            'southWest' => 'South West',
            'upper' => 'Upper',
            'west' => 'West',
        ];
    }
}
