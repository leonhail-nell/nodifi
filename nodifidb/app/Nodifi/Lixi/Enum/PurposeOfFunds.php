<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self investment()
 * @method static self purchaseOfBusinessOrShares()
 * @method static self purchaseOfEquipmentOrAssets()
 * @method static self purchaseOfProperty()
 * @method static self workingCapital()
 *
 * @method static bool isInvestment(int|string $value = null)
 * @method static bool isPurchaseOfBusinessOrShares(int|string $value = null)
 * @method static bool isPurchaseOfEquipmentOrAssets(int|string $value = null)
 * @method static bool isPurchaseOfProperty(int|string $value = null)
 * @method static bool isWorkingCapital(int|string $value = null)
 */
class PurposeOfFunds extends Enum
{
    protected static function values(): array
    {
        return [
            'investment' => 'Investment',
            'purchaseOfBusinessOrShares' => 'Purchase of Business or Shares',
            'purchaseOfEquipmentOrAssets' => 'Purchase of Equipment or Assets',
            'purchaseOfProperty' => 'Purchase of Property',
            'workingCapital' => 'Working Capital',
        ];
    }
}
