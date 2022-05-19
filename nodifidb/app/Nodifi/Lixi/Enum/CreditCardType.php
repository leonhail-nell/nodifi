<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self americanExpress()
 * @method static self bankCard()
 * @method static self dinersClub()
 * @method static self masterCard()
 * @method static self otherCreditCard()
 * @method static self visa()
 *
 * @method static bool isAmericanExpress(int|string $value = null)
 * @method static bool isBankCard(int|string $value = null)
 * @method static bool isDinersClub(int|string $value = null)
 * @method static bool isMasterCard(int|string $value = null)
 * @method static bool isOtherCreditCard(int|string $value = null)
 * @method static bool isVisa(int|string $value = null)
 */
class CreditCardType extends Enum
{
    protected static function values(): array
    {
        return [
            'americanExpress' => 'American Express',
            'bankCard' => 'Bank Card',
            'dinersClub' => 'Diners Club',
            'masterCard' => 'MasterCard',
            'otherCreditCard' => 'Other Credit Card',
            'visa' => 'Visa',
        ];
    }
}
