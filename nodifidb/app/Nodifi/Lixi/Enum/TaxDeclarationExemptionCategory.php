<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self agePension()
 * @method static self carerPayment()
 * @method static self childExemption()
 * @method static self disabilitySupportPension()
 * @method static self nonResidentExemption()
 * @method static self notRequiredForInterestIncome()
 * @method static self notRequiredToLodgeATaxReturn()
 * @method static self parentingPaymentSingle()
 * @method static self specialBenefit()
 * @method static self specialNeedsPension()
 * @method static self veteranAllowance()
 * @method static self veteranPension()
 * @method static self widowBPension()
 * @method static self wifePension()
 *
 * @method static bool isAgePension(int|string $value = null)
 * @method static bool isCarerPayment(int|string $value = null)
 * @method static bool isChildExemption(int|string $value = null)
 * @method static bool isDisabilitySupportPension(int|string $value = null)
 * @method static bool isNonResidentExemption(int|string $value = null)
 * @method static bool isNotRequiredForInterestIncome(int|string $value = null)
 * @method static bool isNotRequiredToLodgeATaxReturn(int|string $value = null)
 * @method static bool isParentingPaymentSingle(int|string $value = null)
 * @method static bool isSpecialBenefit(int|string $value = null)
 * @method static bool isSpecialNeedsPension(int|string $value = null)
 * @method static bool isVeteranAllowance(int|string $value = null)
 * @method static bool isVeteranPension(int|string $value = null)
 * @method static bool isWidowBPension(int|string $value = null)
 * @method static bool isWifePension(int|string $value = null)
 */
class TaxDeclarationExemptionCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'agePension' => 'Age Pension',
            'carerPayment' => 'Carer Payment',
            'childExemption' => 'Child Exemption',
            'disabilitySupportPension' => 'Disability Support Pension',
            'nonResidentExemption' => 'Non-Resident Exemption',
            'notRequiredForInterestIncome' => 'Not Required for Interest Income',
            'notRequiredToLodgeATaxReturn' => 'Not Required to Lodge a Tax Return',
            'parentingPaymentSingle' => 'Parenting Payment Single',
            'specialBenefit' => 'Special Benefit',
            'specialNeedsPension' => 'Special Needs Pension',
            'veteranAllowance' => 'Veteran Allowance',
            'veteranPension' => 'Veteran Pension',
            'widowBPension' => 'Widow B Pension',
            'wifePension' => 'Wife Pension',
        ];
    }
}
