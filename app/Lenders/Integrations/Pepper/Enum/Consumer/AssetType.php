<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self motorvehicle()
 * @method static self motorbike()
 * @method static self caravan()
 * @method static self boat()
 * @method static self personalWatercraft()
 * @method static self solarRenewable()
 * @method static self lowSpeedElecticVehicle()
 * @method static self horseFloat()
 * @method static self mower()
 * @method static self tractor()
 * @method static self trailer()
 * @method static bool isMotorvehicle(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isBoat(int|string $value = null)
 * @method static bool isPersonalWatercraft(int|string $value = null)
 * @method static bool isSolarRenewable(int|string $value = null)
 * @method static bool isLowSpeedElecticVehicle(int|string $value = null)
 * @method static bool isHorseFloat(int|string $value = null)
 * @method static bool isMower(int|string $value = null)
 * @method static bool isTractor(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 */
class AssetType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->value => static::motorvehicle()->value,
            Purchase::marineEngine()->value => static::boat()->value,
            Purchase::motorbikeRoadRegistered()->value => static::motorbike()->value,
            Purchase::motorhome()->value => static::caravan()->value,
            Purchase::trailBikeUnregistered()->value => static::motorbike()->value,
            Purchase::boatMoared()->value => static::boat()->value,
            Purchase::boatTrailered()->value => static::boat()->value,
            Purchase::camperTrailer()->value => static::caravan()->value,
            Purchase::caravan()->value => static::caravan()->value,
            Purchase::jetski()->value => static::personalWatercraft()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    protected static function values(): array
    {
        return [
            'motorvehicle' => 'MOTORVEHICLE',
            'motorbike' => 'MOTORBIKE',
            'caravan' => 'CARAVAN',
            'boat' => 'BOAT',
            'personalWatercraft' => 'PERSONAL WATERCRAFT',
            'solarRenewable' => 'SOLAR/RENEWABLE',
            'lowSpeedElecticVehicle' => 'LOW SPEED ELECTIC VEHICLE',
            'horseFloat' => 'HORSE FLOAT',
            'mower' => 'MOWER',
            'tractor' => 'TRACTOR',
        ];
    }
}
