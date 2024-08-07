<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self accessoryUnit()
 * @method static self carPark()
 * @method static self restricted()
 * @method static bool isAccessoryUnit(int|string $value = null)
 * @method static bool isCarPark(int|string $value = null)
 * @method static bool isRestricted(int|string $value = null)
 */
class TitleSubType extends Enum
{
    protected static function values(): array
    {
        return [
            'accessoryUnit' => 'Accessory Unit',
            'carPark' => 'Car Park',
            'restricted' => 'Restricted',
        ];
    }
}
