<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self leaseback()
 * @method static self refinance()
 * @method static self rollover()
 * @method static self saleandHire()
 *
 * @method static self isLeaseback(int|string $value = null)
 * @method static self isRefinance(int|string $value = null)
 * @method static self isRollover(int|string $value = null)
 * @method static self isSaleandHire(int|string $value = null)
 */
class FinancialTransactionType extends Enum
{
    protected static function values(): array
    {
        return [
            'leaseback' => 'Leaseback',
            'refinance' => 'Refinance',
            'rollover' => 'Rollover',
            'saleandHire' => 'Sale and Hire',
        ];
    }
}
