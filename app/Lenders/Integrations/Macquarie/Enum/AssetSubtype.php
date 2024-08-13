<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self motovCarsHireTravellersAu()
 * @method static self motovCarsOtherCarsAu()
 * @method static self motovCarsOtherCarsCmAu()
 * @method static self motovCarsTaxisAu()
 * @method static self motovLorriesTrucksAu()
 * @method static self motovTrailersAu()
 * @method static self motovUtilitiesVansAu()
 * @method static self motovUtilitiesVansCmAu()
 * @method static bool isMotovCarsHireTravellersAu(int|string $value = null)
 * @method static bool isMotovCarsOtherCarsAu(int|string $value = null)
 * @method static bool isMotovCarsOtherCarsCmAu(int|string $value = null)
 * @method static bool isMotovCarsTaxisAu(int|string $value = null)
 * @method static bool isMotovLorriesTrucksAu(int|string $value = null)
 * @method static bool isMotovTrailersAu(int|string $value = null)
 * @method static bool isMotovUtilitiesVansAu(int|string $value = null)
 * @method static bool isMotovUtilitiesVansCmAu(int|string $value = null)
 */
class AssetSubtype extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PurchaseKind::motorVehicle()->value => static::motovCarsHireTravellersAu()->value,
            PurchaseKind::motorVehicle()->value => static::motovCarsOtherCarsAu()->value,
            PurchaseKind::motorVehicle()->value => static::motovCarsOtherCarsCmAu()->value,
            PurchaseKind::motorVehicle()->value => static::motovCarsTaxisAu()->value,
            PurchaseKind::motorVehicle()->value => static::motovLorriesTrucksAu()->value,
            PurchaseKind::motorVehicle()->value => static::motovUtilitiesVansAu()->value,
            PurchaseKind::motorVehicle()->value => static::motovUtilitiesVansCmAu()->value,
            PurchaseKind::heavyVehicles()->value => static::motovTrailersAu()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'motovCarsHireTravellersAu' => 'MOTOV_CARS_-_HIRE_&_TRAVELLERS_AU',
            'motovCarsOtherCarsAu' => 'MOTOV_CARS_-_OTHER_CARS_AU',
            'motovCarsOtherCarsCmAu' => 'MOTOV_CARS_-_OTHER_CARS_CM_AU',
            'motovCarsTaxisAu' => 'MOTOV_CARS_-_TAXIS_AU',
            'motovLorriesTrucksAu' => 'MOTOV_LORRIES_&_TRUCKS_AU',
            'motovTrailersAu' => 'MOTOV_TRAILERS_AU',
            'motovUtilitiesVansAu' => 'MOTOV_UTILITIES_&_VANS_AU',
            'motovUtilitiesVansCmAu' => 'MOTOV_UTILITIES_&_VANS_CM_AU',
        ];
    }

    public function nodifiEnum(): string
    {
        return PurchaseKind::class;
    }
}
