<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Income as NodifiIncome;
use Spatie\Enum\Enum;

/**
 * @method static self benefitAgedPension()
 * @method static self benefitFamilyTax()
 * @method static self benefitCarerPension()
 * @method static self benefitVetAffairs()
 * @method static self internationalPension()
 * @method static self workersCompensation()
 * @method static self benefitNewstartFamily()
 * @method static self benefitDsp()
 * @method static bool isBenefitAgedPension(int|string $value = null)
 * @method static bool isBenefitFamilyTax(int|string $value = null)
 * @method static bool isBenefitCarerPension(int|string $value = null)
 * @method static bool isBenefitVetAffairs(int|string $value = null)
 * @method static bool isInternationalPension(int|string $value = null)
 * @method static bool isWorkersCompensation(int|string $value = null)
 * @method static bool isBenefitNewstartFamily(int|string $value = null)
 * @method static bool isBenefitDsp(int|string $value = null)
 */
class BenefitType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiIncome::agePension()->value => static::benefitAgedPension()->value,
            NodifiIncome::childCareBenefit()->value => static::benefitFamilyTax()->value,
            NodifiIncome::familyAllowance()->value => static::benefitFamilyTax()->value,
            NodifiIncome::familyTaxBenefit()->value => static::benefitFamilyTax()->value,
            NodifiIncome::parentingPayments()->value => static::benefitFamilyTax()->value,
            NodifiIncome::carerAllowance()->value => static::benefitCarerPension()->value,
            NodifiIncome::defenceServicePension()->value => static::benefitVetAffairs()->value,
            NodifiIncome::widowsAllowance()->value => static::benefitVetAffairs()->value,
            NodifiIncome::otherBenefits()->value => static::internationalPension()->value,
            NodifiIncome::incomeProtectionPayment()->value => static::workersCompensation()->value,
            NodifiIncome::workersCompensation()->value => static::workersCompensation()->value,
            NodifiIncome::newstart()->value => static::benefitNewstartFamily()->value,
            NodifiIncome::youthAllowance()->value => static::benefitNewstartFamily()->value,
            NodifiIncome::disabilitySupportPension()->value => static::benefitDsp()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'benefitAgedPension' => 'benefit_aged_pension',
            'benefitFamilyTax' => 'benefit_family_tax',
            'benefitCarerPension' => 'benefit_carer_pension',
            'benefitVetAffairs' => 'benefit_vet_affairs',
            'internationalPension' => 'international_pension',
            'workersCompensation' => 'workers_compensation',
            'benefitNewstartFamily' => 'benefit_newstart_family',
            'benefitDsp' => 'benefit_dsp',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiIncome::class;
    }
}
