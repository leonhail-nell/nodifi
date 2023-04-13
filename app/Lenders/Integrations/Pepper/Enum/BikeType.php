<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as NodifiPurchase;
use Spatie\Enum\Enum;

/**
 * @method static self onRoad()
 * @method static self offRoad()
 * @method static bool isOnRoad(int|string $value = null)
 * @method static bool isOffRoad(int|string $value = null)
 */
class BikeType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiPurchase::motorbikeRoadRegistered()->value => static::onRoad()->value,
            NodifiPurchase::trailBikeUnregistered()->value => static::offRoad()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiPurchase::class;
    }

    protected static function values(): array
    {
        return [
            'onRoad' => 'On-Road',
            'offRoad' => 'Off-Road',
        ];
    }
}
