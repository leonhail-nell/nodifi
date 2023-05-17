<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Income as NodifiIncome;
use Spatie\Enum\Enum;

/**
 * @method static self primaryJob()
 * @method static self secondJob()
 * @method static self superannuation()
 * @method static self governmentPayments()
 * @method static self childSupport()
 * @method static self dividents()
 * @method static self rentalProperty()
 * @method static self interestIncome()
 * @method static bool isPrimaryJob(int|string $value = null)
 * @method static bool isSecondJob(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isGovernmentPayments(int|string $value = null)
 * @method static bool isChildSupport(int|string $value = null)
 * @method static bool isDividents(int|string $value = null)
 * @method static bool isRentalProperty(int|string $value = null)
 * @method static bool isInterestIncome(int|string $value = null)
 */
class IncomeSource extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiIncome::selfEmployed()->value => static::primaryJob()->value,
            NodifiIncome::businessIncome()->value => static::primaryJob()->value,
            NodifiIncome::PAYGEmployment()->value => static::primaryJob()->value,
            NodifiIncome::privatePension()->value => static::superannuation()->value,
            NodifiIncome::superannuation()->value => static::superannuation()->value,
            NodifiIncome::superannuation()->value => static::incomeProtectionPayment()->value,
            NodifiIncome::newstart()->value => static::governmentPayments()->value,
            NodifiIncome::otherBenefits()->value => static::governmentPayments()->value,
            NodifiIncome::parentingPayments()->value => static::governmentPayments()->value,
            NodifiIncome::widowsAllowance()->value => static::governmentPayments()->value,
            NodifiIncome::youthAllowance()->value => static::governmentPayments()->value,
            NodifiIncome::workersCompensation()->value => static::governmentPayments()->value,
            NodifiIncome::agePension()->value => static::governmentPayments()->value,
            NodifiIncome::carerAllowance()->value => static::governmentPayments()->value,
            NodifiIncome::childCareBenefit()->value => static::governmentPayments()->value,
            NodifiIncome::defenceServicePension()->value => static::governmentPayments()->value,
            NodifiIncome::disabilitySupportPension()->value => static::governmentPayments()->value,
            NodifiIncome::familyAllowance()->value => static::governmentPayments()->value,
            NodifiIncome::familyTaxBenefit()->value => static::governmentPayments()->value,
            NodifiIncome::childSupport()->value => static::childSupport()->value,
            NodifiIncome::dividends()->value => static::dividents()->value,
            NodifiIncome::companyDirector()->value => static::dividents()->value,
            NodifiIncome::otherInvestment()->value => static::dividents()->value,
            NodifiIncome::rentalIncome()->value => static::rentalProperty()->value,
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
            'primaryJob' => 'primary job',
            'secondJob' => 'second job',
            'governmentPayments' => 'government payments',
            'childSupport' => 'child support',
            'rentalProperty' => 'rental property',
            'interestIncome' => 'interest income',
        ];
    }
}
