<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self interestCapitalised()
 * @method static self interestOnly()
 * @method static self interestPartiallyCapitalised()
 * @method static self prepaidInterest()
 * @method static self principalandInterest()
 * @method static self principalInterestFees()
 *
 * @method static self isInterestCapitalised(int|string $value = null)
 * @method static self isInterestOnly(int|string $value = null)
 * @method static self isInterestPartiallyCapitalised(int|string $value = null)
 * @method static self isPrepaidInterest(int|string $value = null)
 * @method static self isPrincipalandInterest(int|string $value = null)
 * @method static self isPrincipalInterestFees(int|string $value = null)
 */
class PaymentType extends Enum
{
    protected static function values(): array
    {
        return [
            'interestCapitalised' => 'Interest Capitalised',
            'interestOnly' => 'Interest Only',
            'interestPartiallyCapitalised' => 'Interest Partially Capitalised',
            'prepaidInterest' => 'Prepaid Interest',
            'principalandInterest' => 'Principal and Interest',
            'principalInterestFees' => 'Principal Interest Fees',
        ];
    }
}
