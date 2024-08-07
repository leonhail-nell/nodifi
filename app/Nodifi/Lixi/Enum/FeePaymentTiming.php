<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self beforeCreditDrawdown()
 * @method static self onCreditDrawdown()
 * @method static self onEventOccurrence()
 * @method static self regularRecurring()
 * @method static bool isBeforeCreditDrawdown(int|string $value = null)
 * @method static bool isOnCreditDrawdown(int|string $value = null)
 * @method static bool isOnEventOccurrence(int|string $value = null)
 * @method static bool isRegularRecurring(int|string $value = null)
 */
class FeePaymentTiming extends Enum
{
    protected static function values(): array
    {
        return [
            'beforeCreditDrawdown' => 'Before Credit Drawdown',
            'onCreditDrawdown' => 'On Credit Drawdown',
            'onEventOccurrence' => 'On Event Occurrence',
            'regularRecurring' => 'Regular Recurring',
        ];
    }
}
