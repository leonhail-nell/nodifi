<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self ATOCashBoosts()
 * @method static self oneOffGovernmentSupplement()
 * @method static self other()
 * @method static self saleOfBusinessAsset()
 * @method static bool isATOCashBoosts(int|string $value = null)
 * @method static bool isOneOffGovernmentSupplement(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSaleOfBusinessAsset(int|string $value = null)
 */
class NonRecurringIncomeType extends Enum
{
    protected static function values(): array
    {
        return [
            'ATOCashBoosts' => 'ATO Cash Boosts',
            'oneOffGovernmentSupplement' => 'One Off Government Supplement',
            'other' => 'Other',
            'saleOfBusinessAsset' => 'Sale of Business Asset',
        ];
    }
}
