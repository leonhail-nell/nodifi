<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self established()
 * @method static self newBuilding()
 * @method static self offThePlan()
 * @method static self vacantLand()
 *
 * @method static bool isEstablished(int|string $value = null)
 * @method static bool isNewBuilding(int|string $value = null)
 * @method static bool isOffThePlan(int|string $value = null)
 * @method static bool isVacantLand(int|string $value = null)
 */
class RealEstateAssetStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'established' => 'Established',
            'newBuilding' => 'New Building',
            'offThePlan' => 'Off the Plan',
            'vacantLand' => 'Vacant Land',
        ];
    }
}
