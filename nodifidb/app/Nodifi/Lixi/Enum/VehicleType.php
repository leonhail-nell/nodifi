<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bicycle()
 * @method static self bodies()
 * @method static self busCoachOrSpecialPurpose()
 * @method static self car()
 * @method static self caravan()
 * @method static self lightCommercial()
 * @method static self locomotive()
 * @method static self motorcycle()
 * @method static self other()
 * @method static self railCars()
 * @method static self trailer()
 * @method static self truck()
 * @method static self watercraft()
 *
 * @method static bool isBicycle(int|string $value = null)
 * @method static bool isBodies(int|string $value = null)
 * @method static bool isBusCoachOrSpecialPurpose(int|string $value = null)
 * @method static bool isCar(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isLightCommercial(int|string $value = null)
 * @method static bool isLocomotive(int|string $value = null)
 * @method static bool isMotorcycle(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRailCars(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isTruck(int|string $value = null)
 * @method static bool isWatercraft(int|string $value = null)
 */
class VehicleType extends Enum
{
    protected static function values(): array
    {
        return [
            'bicycle' => 'Bicycle',
            'bodies' => 'Bodies',
            'busCoachOrSpecialPurpose' => 'Bus Coach or Special Purpose',
            'car' => 'Car',
            'caravan' => 'Caravan',
            'lightCommercial' => 'Light Commercial',
            'locomotive' => 'Locomotive',
            'motorcycle' => 'Motorcycle',
            'other' => 'Other',
            'railCars' => 'Rail Cars',
            'trailer' => 'Trailer',
            'truck' => 'Truck',
            'watercraft' => 'Watercraft',
        ];
    }
}
