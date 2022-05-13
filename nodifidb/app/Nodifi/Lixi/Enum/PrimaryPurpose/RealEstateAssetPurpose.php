<?php

namespace App\Nodifi\Lixi\Enum\PrimaryPurpose;

use Spatie\Enum\Enum;

/**
 * @method static self business()
 * @method static self investment()
 * @method static self ownerOccupied()
 *
 * @method static self isBusiness(int|string $value = null)
 * @method static self isInvestment(int|string $value = null)
 * @method static self isOwnerOccupied(int|string $value = null)
 */
class RealEstateAssetPurpose extends Enum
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
