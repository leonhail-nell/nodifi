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
 * @method static self marine()
 * @method static self otherGoods()
 * @method static self otherGoodsPrimary()
 * @method static bool isMotorvehicle(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isMarine(int|string $value = null)
 * @method static bool isOtherGoods(int|string $value = null)
 * @method static self isOtherGoodsPrimary(int|string $value = null)
 */
class AssetCategory extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->value => static::motorvehicle()->value,
            Purchase::bus()->value => static::motorvehicle()->value,
            Purchase::primeMover()->value => static::motorvehicle()->value,
            Purchase::trailerTruck()->value => static::motorvehicle()->value,
            Purchase::crane()->value => static::motorvehicle()->value,
            Purchase::rigidTruck45t()->value => static::motorvehicle()->value,
            Purchase::yellowGoods()->value => static::motorvehicle()->value,
            Purchase::motorbikeRoadRegistered()->value => static::motorbike()->value,
            Purchase::trailBikeUnregistered()->value => static::motorbike()->value,
            Purchase::motorhome()->value => static::caravan()->value,
            Purchase::camperTrailer()->value => static::caravan()->value,
            Purchase::caravan()->value => static::caravan()->value,
            Purchase::marineEngine()->value => static::marine()->value,
            Purchase::boatMoared()->value => static::marine()->value,
            Purchase::boatTrailered()->value => static::marine()->value,
            Purchase::jetski()->value => static::marine()->value,
        ];
    }

    public static function lenderDefault(): ?BaseEnum
    {
        return static::otherGoods();
    }

    protected static function values(): array
    {
        return [
            'motorvehicle' => 'MOTORVEHICLE',
            'motorbike' => 'MOTORBIKE',
            'caravan' => 'CARAVAN',
            'marine' => 'MARINE',
            'otherGoodsPrimary' => 'OTHER GOODS PRIMARY',
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }
}
