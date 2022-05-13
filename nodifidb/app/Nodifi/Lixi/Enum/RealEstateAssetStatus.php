<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self established()
 * @method static self newBuilding()
 * @method static self offthePlan()
 * @method static self vacantLand()
 *
 * @method static self isEstablished(int|string $value = null)
 * @method static self isNewBuilding(int|string $value = null)
 * @method static self isOffthePlan(int|string $value = null)
 * @method static self isVacantLand(int|string $value = null)
 */
class RealEstateAssetStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'established' => 'Established',
            'newBuilding' => 'New Building',
            'offthePlan' => 'Off the Plan',
            'vacantLand' => 'Vacant Land',
        ];
    }
}
