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
    public function income(): ?string
    {
        return Arr::get([
            'abstudy' => '12-11',
            'agePension' => '12-3',
            'austudy' => '12-11',
            'carerPayment' => '12-4',
            'childSupport' => '12-15',
            'crisisPayment' => '12-11',
            'disabilitySupportPension' => '12-7',
            'familyAllowance' => '12-8',
            'mobilityAllowance' => '12-11',
            'other' => '12-11',
            'parentingPayment' => '12-12',
            'widowsAllowance' => '12-13',
            'youthAllowance' => '12-14',
        ], $this->label);
    }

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
