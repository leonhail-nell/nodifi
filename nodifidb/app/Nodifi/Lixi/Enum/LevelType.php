<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self basement()
 * @method static self floor()
 * @method static self ground()
 * @method static self level()
 * @method static self lowerGroundFloor()
 * @method static self lowerLevel()
 * @method static self mezzanine()
 * @method static self observationDeck()
 * @method static self parking()
 * @method static self penthouse()
 * @method static self platform()
 * @method static self podium()
 * @method static self rooftop()
 * @method static self subbasement()
 * @method static self upperGroundFloor()
 *
 * @method static bool isBasement(int|string $value = null)
 * @method static bool isFloor(int|string $value = null)
 * @method static bool isGround(int|string $value = null)
 * @method static bool isLevel(int|string $value = null)
 * @method static bool isLowerGroundFloor(int|string $value = null)
 * @method static bool isLowerLevel(int|string $value = null)
 * @method static bool isMezzanine(int|string $value = null)
 * @method static bool isObservationDeck(int|string $value = null)
 * @method static bool isParking(int|string $value = null)
 * @method static bool isPenthouse(int|string $value = null)
 * @method static bool isPlatform(int|string $value = null)
 * @method static bool isPodium(int|string $value = null)
 * @method static bool isRooftop(int|string $value = null)
 * @method static bool isSubbasement(int|string $value = null)
 * @method static bool isUpperGroundFloor(int|string $value = null)
 */
class LevelType extends Enum
{
    protected static function values(): array
    {
        return [
            'basement' => 'Basement',
            'floor' => 'Floor',
            'ground' => 'Ground',
            'level' => 'Level',
            'lowerGroundFloor' => 'Lower Ground Floor',
            'lowerLevel' => 'Lower Level',
            'mezzanine' => 'Mezzanine',
            'observationDeck' => 'Observation Deck',
            'parking' => 'Parking',
            'penthouse' => 'Penthouse',
            'platform' => 'Platform',
            'podium' => 'Podium',
            'rooftop' => 'Rooftop',
            'subBasement' => 'Sub-basement',
            'upperGroundFloor' => 'Upper Ground Floor',
        ];
    }
}
