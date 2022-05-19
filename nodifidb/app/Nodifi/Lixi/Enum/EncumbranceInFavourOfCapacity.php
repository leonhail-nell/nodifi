<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self assetHeldInOwnRightAndOnBehalfOfTrust()
 * @method static self limitedToParticularPropertyOrAsset()
 * @method static self ownRightOnly()
 * @method static self partnership()
 * @method static self trustAssetsOnly()
 *
 * @method static bool isAssetHeldInOwnRightAndOnBehalfOfTrust(int|string $value = null)
 * @method static bool isLimitedToParticularPropertyOrAsset(int|string $value = null)
 * @method static bool isOwnRightOnly(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isTrustAssetsOnly(int|string $value = null)
 */
class EncumbranceInFavourOfCapacity extends Enum
{
    protected static function values(): array
    {
        return [
            'assetHeldInOwnRightAndOnBehalfOfTrust' => 'Asset Held in Own Right and on Behalf of Trust',
            'limitedToParticularPropertyOrAsset' => 'Limited to Particular Property or Asset',
            'ownRightOnly' => 'Own Right Only',
            'partnership' => 'Partnership',
            'trustAssetsOnly' => 'Trust Assets Only',
        ];
    }
}
