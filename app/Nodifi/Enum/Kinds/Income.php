<?php

namespace App\Nodifi\Enum\Kinds;

use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self income()
 * @method static self centrelink()
 * @method static self agePension()
 * @method static self carerAllowance()
 * @method static self childCareBenefit()
 * @method static self defenceServicePension()
 * @method static self disabilitySupportPension()
 * @method static self familyAllowance()
 * @method static self familyTaxBenefit()
 * @method static self newstart()
 * @method static self otherBenefits()
 * @method static self parentingPayments()
 * @method static self widowsAllowance()
 * @method static self youthAllowance()
 * @method static self childSupport()
 * @method static self companyDirector()
 * @method static self investmentIncome()
 * @method static self dividends()
 * @method static self otherInvestment()
 * @method static self privatePension()
 * @method static self rentalIncome()
 * @method static self superannuation()
 * @method static self noIncome()
 * @method static self otherIncome()
 * @method static self incomeProtectionPayment()
 * @method static self otherIncome()
 * @method static self workersCompensation()
 * @method static self PAYGEmployment()
 * @method static self selfEmployed()
 * @method static self businessIncome()
 * @method static self isIncome(int|string $value = null)
 * @method static self isCentrelink(int|string $value = null)
 * @method static self isAgePension(int|string $value = null)
 * @method static self isCarerAllowance(int|string $value = null)
 * @method static self isChildCareBenefit(int|string $value = null)
 * @method static self isDefenceServicePension(int|string $value = null)
 * @method static self isDisabilitySupportPension(int|string $value = null)
 * @method static self isFamilyAllowance(int|string $value = null)
 * @method static self isFamilyTaxBenefit(int|string $value = null)
 * @method static self isNewstart(int|string $value = null)
 * @method static self isOtherBenefits(int|string $value = null)
 * @method static self isParentingPayments(int|string $value = null)
 * @method static self isWidowsAllowance(int|string $value = null)
 * @method static self isYouthAllowance(int|string $value = null)
 * @method static self isChildSupport(int|string $value = null)
 * @method static self isCompanyDirector(int|string $value = null)
 * @method static self isInvestmentIncome(int|string $value = null)
 * @method static self isDividends(int|string $value = null)
 * @method static self isOtherInvestment(int|string $value = null)
 * @method static self isPrivatePension(int|string $value = null)
 * @method static self isRentalIncome(int|string $value = null)
 * @method static self isSuperannuation(int|string $value = null)
 * @method static self isNoIncome(int|string $value = null)
 * @method static self isOtherIncome(int|string $value = null)
 * @method static self isIncomeProtectionPayment(int|string $value = null)
 * @method static self isOtherIncome(int|string $value = null)
 * @method static self isWorkersCompensation(int|string $value = null)
 * @method static self isPAYGEmployment(int|string $value = null)
 * @method static self isSelfEmployed(int|string $value = null)
 * @method static self isBusinessIncome(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Income extends Kind
{
    public static function fromEmploymentJobStatus(?EmploymentJobStatus $employmentJobStatus): self
    {
        return match ($employmentJobStatus) {
            EmploymentJobStatus::fullTime() => static::PAYGEmployment(),
            EmploymentJobStatus::partTime() => static::PAYGEmployment(),
            EmploymentJobStatus::casual() => static::PAYGEmployment(),
            EmploymentJobStatus::contract() => static::PAYGEmployment(),
            EmploymentJobStatus::selfEmployedSoleTrader() => static::selfEmployed(),
            EmploymentJobStatus::selfEmployedCompany() => static::selfEmployed(),
            EmploymentJobStatus::selfEmployedOther() => static::selfEmployed(),
            EmploymentJobStatus::notGainFullyEmployed() => static::noIncome(),
            default => static::otherIncome()
        };
    }

    public function isProperty(): bool
    {
        return in_array($this->value, [
            static::rentalIncome(),
            static::investmentIncome(),
        ]);
    }
}
