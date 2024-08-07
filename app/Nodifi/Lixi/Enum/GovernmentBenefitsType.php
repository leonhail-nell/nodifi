<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self abstudy()
 * @method static self agePension()
 * @method static self austudy()
 * @method static self carerAllowance()
 * @method static self carerPayment()
 * @method static self childSupport()
 * @method static self crisisPayment()
 * @method static self disabilitySupportPension()
 * @method static self familyAllowance()
 * @method static self governmentBenefitSupplements()
 * @method static self mobilityAllowance()
 * @method static self other()
 * @method static self parentingPayment()
 * @method static self servicePension()
 * @method static self widowsAllowance()
 * @method static self youthAllowance()
 * @method static bool isAbstudy(int|string $value = null)
 * @method static bool isAgePension(int|string $value = null)
 * @method static bool isAustudy(int|string $value = null)
 * @method static bool isCarerAllowance(int|string $value = null)
 * @method static bool isCarerPayment(int|string $value = null)
 * @method static bool isChildSupport(int|string $value = null)
 * @method static bool isCrisisPayment(int|string $value = null)
 * @method static bool isDisabilitySupportPension(int|string $value = null)
 * @method static bool isFamilyAllowance(int|string $value = null)
 * @method static bool isGovernmentBenefitSupplements(int|string $value = null)
 * @method static bool isMobilityAllowance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isParentingPayment(int|string $value = null)
 * @method static bool isServicePension(int|string $value = null)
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
            'carerAllowance' => 'Carer Allowance',
            'carerPayment' => 'Carer Payment',
            'childSupport' => 'Child Support',
            'crisisPayment' => 'Crisis Payment',
            'disabilitySupportPension' => 'Disability Support Pension',
            'familyAllowance' => 'Family Allowance',
            'governmentBenefitSupplements' => 'Government Benefit Supplements',
            'mobilityAllowance' => 'Mobility Allowance',
            'other' => 'Other',
            'parentingPayment' => 'Parenting Payment',
            'servicePension' => 'Service Pension',
            'widowsAllowance' => 'Widows Allowance',
            'youthAllowance' => 'Youth Allowance',
        ];
    }

    public function incomeKind(): ?string
    {
        return [
            'abstudy' => '12-11',
            'agePension' => '12-3',
            'austudy' => '12-11',
            'carerAllowance' => '12-4',
            'carerPayment' => '12-4',
            'childSupport' => '12-15',
            'crisisPayment' => '12-11',
            'disabilitySupportPension' => '12-7',
            'familyAllowance' => '12-8',
            'governmentBenefitSupplements' => '12-11',
            'mobilityAllowance' => '12-11',
            'other' => '12-11',
            'parentingPayment' => '12-12',
            'servicePension' => '12-6',
            'widowsAllowance' => '12-13',
            'youthAllowance' => '12-14',
        ][$this->label] ?? null;
    }
}
