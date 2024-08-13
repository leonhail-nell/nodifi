<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\Enum\Enum;

/**
 * @method static self roadBike()
 * @method static self cruiser()
 * @method static self atvOrQuad()
 * @method static self dirtBike()
 * @method static self sxsOrUtv()
 * @method static bool isRoadBike(int|string $value = null)
 * @method static bool isCruiser(int|string $value = null)
 * @method static bool isAtvOrQuad(int|string $value = null)
 * @method static bool isDirtBike(int|string $value = null)
 * @method static bool isSxsOrUtv(int|string $value = null)
 */
class MotorBikeType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PurchaseKind::motorbikeRoadRegistered()->value => static::roadBike()->value,
            PurchaseKind::trailBikeUnregistered()->value => static::dirtBike()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'roadBike' => 'road_bike',
            'cruiser' => 'cruiser',
            'atvOrQuad' => 'atv_or_quad',
            'dirtBike' => 'dirt_bike',
            'sxsOrUtv' => 'sxs_or_utv',
        ];
    }

    public function nodifiEnum(): string
    {
        return PurchaseKind::class;
    }
}
