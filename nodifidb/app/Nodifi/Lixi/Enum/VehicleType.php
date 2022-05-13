<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bicycle()
 * @method static self bodies()
 * @method static self busCoachorSpecialPurpose()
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
 * @method static self isBicycle(int|string $value = null)
 * @method static self isBodies(int|string $value = null)
 * @method static self isBusCoachorSpecialPurpose(int|string $value = null)
 * @method static self isCar(int|string $value = null)
 * @method static self isCaravan(int|string $value = null)
 * @method static self isLightCommercial(int|string $value = null)
 * @method static self isLocomotive(int|string $value = null)
 * @method static self isMotorcycle(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isRailCars(int|string $value = null)
 * @method static self isTrailer(int|string $value = null)
 * @method static self isTruck(int|string $value = null)
 * @method static self isWatercraft(int|string $value = null)
 */
class VehicleType extends Enum
{
    protected static function values(): array
    {
        return [
            'bicycle' => 'Bicycle',
            'bodies' => 'Bodies',
            'busCoachorSpecialPurpose' => 'Bus Coach or Special Purpose',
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
