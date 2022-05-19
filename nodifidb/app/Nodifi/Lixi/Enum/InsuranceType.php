<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bodyCorporate()
 * @method static self buildingInsurance()
 * @method static self buildingReplacement()
 * @method static self consumerCreditInsurance()
 * @method static self disablement()
 * @method static self homeContentsInsurance()
 * @method static self incomeProtection()
 * @method static self involuntaryUnemployment()
 * @method static self LMI()
 * @method static self lifeInsurance()
 * @method static self other()
 * @method static self trauma()
 *
 * @method static bool isBodyCorporate(int|string $value = null)
 * @method static bool isBuildingInsurance(int|string $value = null)
 * @method static bool isBuildingReplacement(int|string $value = null)
 * @method static bool isConsumerCreditInsurance(int|string $value = null)
 * @method static bool isDisablement(int|string $value = null)
 * @method static bool isHomeContentsInsurance(int|string $value = null)
 * @method static bool isIncomeProtection(int|string $value = null)
 * @method static bool isInvoluntaryUnemployment(int|string $value = null)
 * @method static bool isLMI(int|string $value = null)
 * @method static bool isLifeInsurance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isTrauma(int|string $value = null)
 */
class InsuranceType extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporate' => 'Body Corporate',
            'buildingInsurance' => 'Building Insurance',
            'buildingReplacement' => 'Building Replacement',
            'consumerCreditInsurance' => 'Consumer Credit Insurance',
            'disablement' => 'Disablement',
            'homeContentsInsurance' => 'Home Contents Insurance',
            'incomeProtection' => 'Income Protection',
            'involuntaryUnemployment' => 'Involuntary Unemployment',
            'lifeInsurance' => 'Life Insurance',
            'other' => 'Other',
            'trauma' => 'Trauma',
        ];
    }
}
