<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Income as NodifiIncome;
use Spatie\Enum\Enum;

/**
 * @method static self otherIncome()
 * @method static self businessIncome()
 * @method static self rentalIncome()
 * @method static self dividends()
 * @method static self paygIncome()
 * @method static self maintenanceIncome()
 * @method static self selfEmployedIncome()
 * @method static self benefitAgedPension()
 * @method static self benefitCarerPension()
 * @method static self benefitDsp()
 * @method static self benefitNewstartFamily()
 * @method static self benefitFamilyTax()
 * @method static self benefitVetAffairs()
 * @method static self workersCompensation()
 * @method static self internationalPension()
 * @method static self fosterIncome()
 * @method static bool isOtherIncome(int|string $value = null)
 * @method static bool isBusinessIncome(int|string $value = null)
 * @method static bool isRentalIncome(int|string $value = null)
 * @method static bool isDividends(int|string $value = null)
 * @method static bool isPaygIncome(int|string $value = null)
 * @method static bool isMaintenanceIncome(int|string $value = null)
 * @method static bool isSelfEmployedIncome(int|string $value = null)
 * @method static bool isBenefitagedPension(int|string $value = null)
 * @method static bool isBenefitCarerPension(int|string $value = null)
 * @method static bool isBenefitDsp(int|string $value = null)
 * @method static bool isBenefitNewstartFamily(int|string $value = null)
 * @method static bool isBenefitFamilyTax(int|string $value = null)
 * @method static bool isBenefitVetAffairs(int|string $value = null)
 * @method static bool isWorkersCompensation(int|string $value = null)
 * @method static bool isInternationalPension(int|string $value = null)
 * @method static bool isFosterIncome(int|string $value = null)
 */
class IncomeType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiIncome::companyDirector()->value => static::businessIncome()->value,
            NodifiIncome::selfEmployed()->value => static::businessIncome()->value,
            NodifiIncome::businessIncome()->value => static::businessIncome()->value,
            NodifiIncome::rentalIncome()->value => static::rentalIncome()->value,
            NodifiIncome::dividends()->value => static::dividends()->value,
            NodifiIncome::PAYGEmployment()->value => static::paygIncome()->value,
            NodifiIncome::childSupport()->value => static::maintenanceIncome()->value,
            NodifiIncome::agePension()->value => static::benefitAgedPension()->value,
            NodifiIncome::carerAllowance()->value => static::benefitCarerPension()->value,
            NodifiIncome::disabilitySupportPension()->value => static::benefitDsp()->value,
            NodifiIncome::newstart()->value => static::benefitNewstartFamily()->value,
            NodifiIncome::childCareBenefit()->value => static::benefitFamilyTax()->value,
            NodifiIncome::familyAllowance()->value => static::benefitFamilyTax()->value,
            NodifiIncome::familyTaxBenefit()->value => static::benefitFamilyTax()->value,
            NodifiIncome::defenceServicePension()->value => static::benefitVetAffairs()->value,
            NodifiIncome::otherBenefits()->value => static::benefitVetAffairs()->value,
            NodifiIncome::parentingPayments()->value => static::benefitVetAffairs()->value,
            NodifiIncome::widowsAllowance()->value => static::benefitVetAffairs()->value,
            NodifiIncome::youthAllowance()->value => static::benefitVetAffairs()->value,
            NodifiIncome::otherInvestment()->value => static::benefitVetAffairs()->value,
            NodifiIncome::privatePension()->value => static::benefitVetAffairs()->value,
            NodifiIncome::superannuation()->value => static::benefitVetAffairs()->value,
            NodifiIncome::incomeProtectionPayment()->value => static::benefitVetAffairs()->value,
            NodifiIncome::workersCompensation()->value => static::workersCompensation()->value,
            NodifiIncome::otherIncome()->value => static::workersCompensation()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiIncome::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'otherIncome' => 'other_income',
            'businessIncome' => 'business_income',
            'rentalIncome' => 'rental_income',
            'dividends' => 'dividends',
            'paygIncome' => 'payg_income',
            'maintenanceIncome' => 'maintenance_income',
            'selfEmployedIncome' => 'self_employed_income',
            'benefitAgedPension' => 'benefit_aged_pension',
            'benefitCarerPension' => 'benefit_carer_pension',
            'benefitDsp' => 'benefit_dsp',
            'benefitNewstartFamily' => 'benefit_newstart_family',
            'benefitFamilyTax' => 'benefit_family_tax',
            'benefitVetAffairs' => 'benefit_vet_affairs',
            'workersCompensation' => 'workers_compensation',
            'internationalPension' => 'international_pension',
            'fosterIncome' => 'foster_income',
        ];
    }
}
