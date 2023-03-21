<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self motorvehicle()
 * @method static self caravan()
 * @method static self motorbike()
 * @method static self marine()
 * @method static self otherGoods()
 * @method static bool isMotorvehicle(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isMarine(int|string $value = null)
 * @method static bool isOtherGoods(int|string $value = null)
 */
class AssetCategory extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->label => static::motorvehicle()->value,
            Purchase::marineEngine()->label => static::marine()->value,
            Purchase::motorbikeRoadRegistered()->label => static::motorbike()->value,
            Purchase::motorhome()->label => static::caravan()->value,
            Purchase::trailBikeUnregistered()->label => static::motorbike()->value,
            Purchase::boatMoared()->label => static::marine()->value,
            Purchase::boatTrailered()->label => static::marine()->value,
            Purchase::camperTrailer()->label => static::caravan()->value,
            Purchase::jetski()->label => static::marine()->value,
        ];
    }

    public static function lenderDefault(): ?BaseEnum
    {
        return static::otherGoods();
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    protected static function values(): array
    {
        return [
            'motorvehicle' => 'MOTORVEHICLE',
            'caravan' => 'CARAVAN',
            'motorbike' => 'MOTORBIKE',
            'marine' => 'MARINE',
            'otherGoods' => 'OTHER GOODS',
        ];
    }
}
