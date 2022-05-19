<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self business()
 * @method static self investment()
 * @method static self ownerOccupied()
 *
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isInvestment(int|string $value = null)
 * @method static bool isOwnerOccupied(int|string $value = null)
 */
class PrimaryPurposeRealEstateAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'business' => 'Business',
            'investment' => 'Investment',
            'ownerOccupied' => 'Owner Occupied',
        ];
    }
}
