<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self leaseback()
 * @method static self refinance()
 * @method static self rollover()
 * @method static self saleAndHire()
 *
 * @method static bool isLeaseback(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 * @method static bool isRollover(int|string $value = null)
 * @method static bool isSaleAndHire(int|string $value = null)
 */
class FinancialTransactionType extends Enum
{
    protected static function values(): array
    {
        return [
            'leaseback' => 'Leaseback',
            'refinance' => 'Refinance',
            'rollover' => 'Rollover',
            'saleAndHire' => 'Sale and Hire',
        ];
    }
}
