<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self interestCapitalised()
 * @method static self interestOnly()
 * @method static self interestPartiallyCapitalised()
 * @method static self prepaidInterest()
 * @method static self principalInterestFees()
 * @method static self principalAndInterest()
 *
 * @method static bool isInterestCapitalised(int|string $value = null)
 * @method static bool isInterestOnly(int|string $value = null)
 * @method static bool isInterestPartiallyCapitalised(int|string $value = null)
 * @method static bool isPrepaidInterest(int|string $value = null)
 * @method static bool isPrincipalInterestFees(int|string $value = null)
 * @method static bool isPrincipalAndInterest(int|string $value = null)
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
            'principalInterestFees' => 'Principal Interest Fees',
            'principalAndInterest' => 'Principal and Interest',
        ];
    }
}
