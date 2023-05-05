<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self motorvehicle()
 * @method static self motorbike()
 * @method static self caravan()
 * @method static self otherGoodsPrimary()
 * @method static self otherGoodsSecondary()
 * @method static self otherGoodsTertiary()
 * @method static bool isMotorvehicle(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isMarine(int|string $value = null)
 * @method static self isOtherGoodsPrimary(int|string $value = null)
 * @method static self isOtherGoodsSecondary(int|string $value = null)
 * @method static self isOtherGoodsTertiary(int|string $value = null)
 */
class AssetCategory extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->value => static::motorvehicle()->value,
            Purchase::motorbikeRoadRegistered()->value => static::motorbike()->value,
            Purchase::trailBikeUnregistered()->value => static::motorbike()->value,
            Purchase::motorhome()->value => static::caravan()->value,
            Purchase::camperTrailer()->value => static::caravan()->value,
            Purchase::caravan()->value => static::caravan()->value,
            Purchase::lightTrailer()->value => static::otherGoodsPrimary()->value,
            Purchase::bus()->value => static::otherGoodsPrimary()->value,
            Purchase::crane()->value => static::otherGoodsPrimary()->value,
            Purchase::primeMover()->value => static::otherGoodsPrimary()->value,
            Purchase::rigidTruck45t()->value => static::otherGoodsPrimary()->value,
            Purchase::trailerTruck()->value => static::otherGoodsPrimary()->value,
            Purchase::agriculturalMachinery()->value => static::otherGoodsPrimary()->value,
            Purchase::yellowGoods()->value => static::otherGoodsPrimary()->value,
            Purchase::materialHandlingForkLiftsEtc()->value => static::otherGoodsPrimary()->value,
            Purchase::horseFloat()->value => static::otherGoodsPrimary()->value,
            Purchase::industrialPlantLathesEtc()->value => static::otherGoodsSecondary()->value,
            Purchase::medicalEquipment()->value => static::otherGoodsSecondary()->value,
            Purchase::computerHardware()->value => static::otherGoodsTertiary()->value,
            Purchase::officeEquipmentCopiersEtc()->value => static::otherGoodsTertiary()->value,
            Purchase::otherNotListed()->value => static::otherGoodsTertiary()->value,
            Purchase::POSSystems()->value => static::otherGoodsTertiary()->value,
            Purchase::solarEquipment()->value => static::otherGoodsTertiary()->value,
        ];
    }

    public static function lenderDefault(): ?BaseEnum
    {
        return static::otherGoodsTertiary();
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
            'otherGoodsPrimary' => 'OTHER GOODS PRIMARY',
            'otherGoodsSecondary' => 'OTHER GOODS SECONDARY',
            'otherGoodsTertiary' => 'OTHER GOODS TERTIARY',
        ];
    }
}
