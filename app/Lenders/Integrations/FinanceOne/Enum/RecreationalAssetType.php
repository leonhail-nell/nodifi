<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\Enum\Enum;

/**
 * @method static self caravan()
 * @method static self camperTrailer()
 * @method static self popTop()
 * @method static self expander()
 * @method static self offroadCaravan()
 * @method static self offroadCamper()
 * @method static self trailer()
 * @method static self horseTrailer()
 * @method static self motorHome()
 * @method static self camperVan()
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isCamperTrailer(int|string $value = null)
 * @method static bool isPopTop(int|string $value = null)
 * @method static bool isExpander(int|string $value = null)
 * @method static bool isOffroadCaravan(int|string $value = null)
 * @method static bool isOffroadCamper(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isHorseTrailer(int|string $value = null)
 * @method static bool isMotorHome(int|string $value = null)
 * @method static bool isCamperVan(int|string $value = null)
 */
class RecreationalAssetType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PurchaseKind::camperTrailer()->value => static::camperTrailer()->value,
            PurchaseKind::caravan()->value => static::caravan()->value,
            PurchaseKind::horseFloat()->value => static::horseTrailer()->value,
            PurchaseKind::lightTrailer()->value => static::trailer()->value,
            PurchaseKind::motorhome()->value => static::motorHome()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'camperTrailer' => 'camper_trailer',
            'popTop' => 'pop_top',
            'offroadCaravan' => 'off_road_caravan',
            'offroadCamper' => 'off_road_camper',
            'horseTrailer' => 'horse_trailer',
            'motorHome' => 'motor_home',
            'camperVan' => 'camper_van',
        ];
    }

    public function nodifiEnum(): string
    {
        return PurchaseKind::class;
    }
}
