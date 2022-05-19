<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self owns()
 * @method static self ownsExistingMortgage()
 * @method static self purchasing()
 * @method static self sold()
 * @method static self transfer()
 *
 * @method static bool isOwns(int|string $value = null)
 * @method static bool isOwnsExistingMortgage(int|string $value = null)
 * @method static bool isPurchasing(int|string $value = null)
 * @method static bool isSold(int|string $value = null)
 * @method static bool isTransfer(int|string $value = null)
 */
class AssetTransaction extends Enum
{
    protected static function values(): array
    {
        return [
            'owns' => 'Owns',
            'ownsExistingMortgage' => 'Owns Existing Mortgage',
            'purchasing' => 'Purchasing',
            'sold' => 'Sold',
            'transfer' => 'Transfer',
        ];
    }
}
