<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\Enum\Enum;

/**
 * @method static self personalWatercraft()
 * @method static self cruiser()
 * @method static self leisure()
 * @method static self skiBoat()
 * @method static self fishing()
 * @method static self sail()
 * @method static bool isPersonalWatercraft(int|string $value = null)
 * @method static bool isCruiser(int|string $value = null)
 * @method static bool isLeisure(int|string $value = null)
 * @method static bool isSkiBoat(int|string $value = null)
 * @method static bool isFishing(int|string $value = null)
 * @method static bool isSail(int|string $value = null)
 */
class WaterCraftType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PurchaseKind::jetski()->value => static::leisure()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'personalWatercraft' => 'personal_watercraft',
            'cruiser' => 'cruiser',
            'leisure' => 'leisure',
            'skiBoat' => 'ski_boat',
            'sail' => 'sail',
        ];
    }

    public function nodifiEnum(): string
    {
        return PurchaseKind::class;
    }
}
