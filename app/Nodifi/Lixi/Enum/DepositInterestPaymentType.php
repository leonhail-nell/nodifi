<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self capitalisedPeriodically()
 * @method static self capitalisedAtMaturity()
 * @method static self paidOutPeriodically()
 * @method static self paidOutAtMaturity()
 * @method static bool isCapitalisedPeriodically(int|string $value = null)
 * @method static bool isCapitalisedAtMaturity(int|string $value = null)
 * @method static bool isPaidOutPeriodically(int|string $value = null)
 * @method static bool isPaidOutAtMaturity(int|string $value = null)
 */
class DepositInterestPaymentType extends Enum
{
    protected static function values(): array
    {
        return [
            'capitalisedPeriodically' => 'Capitalised Periodically',
            'capitalisedAtMaturity' => 'Capitalised at Maturity',
            'paidOutPeriodically' => 'Paid Out Periodically',
            'paidOutAtMaturity' => 'Paid Out at Maturity',
        ];
    }
}
