<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bearerSecurities()
 * @method static self debentures()
 * @method static self inscribedStockCth()
 * @method static self inscribedStockState()
 * @method static self listedShares()
 * @method static self options()
 * @method static self unlistedShares()
 *
 * @method static bool isBearerSecurities(int|string $value = null)
 * @method static bool isDebentures(int|string $value = null)
 * @method static bool isInscribedStockCth(int|string $value = null)
 * @method static bool isInscribedStockState(int|string $value = null)
 * @method static bool isListedShares(int|string $value = null)
 * @method static bool isOptions(int|string $value = null)
 * @method static bool isUnlistedShares(int|string $value = null)
 */
class ShareType extends Enum
{
    protected static function values(): array
    {
        return [
            'bearerSecurities' => 'Bearer Securities',
            'debentures' => 'Debentures',
            'inscribedStockCth' => 'Inscribed Stock Cth',
            'inscribedStockState' => 'Inscribed Stock State',
            'listedShares' => 'Listed Shares',
            'options' => 'Options',
            'unlistedShares' => 'Unlisted Shares',
        ];
    }
}
