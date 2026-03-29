<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bus()
 * @method static self cabChassis()
 * @method static self convertible()
 * @method static self coupe()
 * @method static self hatch()
 * @method static self lightTruck()
 * @method static self peopleMover()
 * @method static self sedan()
 * @method static self suv()
 * @method static self ute()
 * @method static self van()
 * @method static self wagon()
 * @method static bool isBus(int|string $value = null)
 * @method static bool isCabChassis(int|string $value = null)
 * @method static bool isConvertible(int|string $value = null)
 * @method static bool isCoupe(int|string $value = null)
 * @method static bool isHatch(int|string $value = null)
 * @method static bool isLightTruck(int|string $value = null)
 * @method static bool isPeopleMover(int|string $value = null)
 * @method static bool isSedan(int|string $value = null)
 * @method static bool isSuv(int|string $value = null)
 * @method static bool isUte(int|string $value = null)
 * @method static bool isVan(int|string $value = null)
 * @method static bool isWagon(int|string $value = null)
 */
class MotorVehicleType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return array_map('strval', static::values());
    }

    protected static function values(): array
    {
        return [
            'cabChassis' => 'cab_chassis',
            'lightTruck' => 'light_truck',
            'peopleMover' => 'people_mover',
        ];
    }
}
