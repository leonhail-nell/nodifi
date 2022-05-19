<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self abstudy()
 * @method static self agePension()
 * @method static self austudy()
 * @method static self carerPayment()
 * @method static self childSupport()
 * @method static self crisisPayment()
 * @method static self disabilitySupportPension()
 * @method static self familyAllowance()
 * @method static self mobilityAllowance()
 * @method static self other()
 * @method static self parentingPayment()
 * @method static self widowsAllowance()
 * @method static self youthAllowance()
 *
 * @method static bool isAbstudy(int|string $value = null)
 * @method static bool isAgePension(int|string $value = null)
 * @method static bool isAustudy(int|string $value = null)
 * @method static bool isCarerPayment(int|string $value = null)
 * @method static bool isChildSupport(int|string $value = null)
 * @method static bool isCrisisPayment(int|string $value = null)
 * @method static bool isDisabilitySupportPension(int|string $value = null)
 * @method static bool isFamilyAllowance(int|string $value = null)
 * @method static bool isMobilityAllowance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isParentingPayment(int|string $value = null)
 * @method static bool isWidowsAllowance(int|string $value = null)
 * @method static bool isYouthAllowance(int|string $value = null)
 */
class GovernmentBenefitsType extends Enum
{
    protected static function values(): array
    {
        return [
            'abstudy' => 'Abstudy',
            'agePension' => 'Age Pension',
            'austudy' => 'Austudy',
            'carerPayment' => 'Carer Payment',
            'childSupport' => 'Child Support',
            'crisisPayment' => 'Crisis Payment',
            'disabilitySupportPension' => 'Disability Support Pension',
            'familyAllowance' => 'Family Allowance',
            'mobilityAllowance' => 'Mobility Allowance',
            'other' => 'Other',
            'parentingPayment' => 'Parenting Payment',
            'widowsAllowance' => 'Widows Allowance',
            'youthAllowance' => 'Youth Allowance',
        ];
    }
}
