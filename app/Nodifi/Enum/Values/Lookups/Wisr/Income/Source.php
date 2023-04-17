<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr\Income;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Income;
use Spatie\Enum\Enum;

/**
 * @method static self investmentsInterest()
 * @method static self investmentsDividends()
 * @method static self rentalIncome()
 * @method static self selfEmployedBusinessIncome()
 * @method static self governmentBenefits()
 * @method static bool isInvestmentsInterest(int|string $value = null)
 * @method static bool isInvestmentsDividends(int|string $value = null)
 * @method static bool isRentalIncome(int|string $value = null)
 * @method static bool isSelfEmployedBusinessIncome(int|string $value = null)
 * @method static bool isGovernmentBenefits(int|string $value = null)
 */
class Source extends Enum implements Nodifiable
{
    use MapsToLender;

    protected static function labels(): array
    {
        return [
            'investmentsInterest' => 'investments-interest',
            'investmentsDividends' => 'investments-dividends',
            'rentalIncome' => 'rental-income',
            'selfEmployedBusinessIncome' => 'self-employed-business-income',
            'governmentBenefits' => 'government-benefits',
        ];
    }

    public static function map(): array
    {
        return [
            Income::privatePension()->value => static::investmentsInterest()->value,
            Income::otherInvestment()->value => static::investmentsInterest()->value,
            Income::dividends()->value => static::investmentsDividends()->value,
            Income::rentalIncome()->value => static::rentalIncome()->value,
            Income::selfEmployed()->value => static::selfEmployedBusinessIncome()->value,
            Income::agePension()->value => static::governmentBenefits()->value,
            Income::familyTaxBenefit()->value => static::governmentBenefits()->value,
            Income::otherBenefits()->value => static::governmentBenefits()->value,
            Income::widowsAllowance()->value => static::governmentBenefits()->value,
            Income::newstart()->value => static::governmentBenefits()->value,
            Income::parentingPayments()->value => static::governmentBenefits()->value,
            Income::youthAllowance()->value => static::governmentBenefits()->value,
            Income::carerAllowance()->value => static::governmentBenefits()->value,
            Income::superannuation()->value => static::investmentsDividends()->value,
            Income::childSupport()->value => static::governmentBenefits()->value,
            Income::childCareBenefit()->value => static::governmentBenefits()->value,
            Income::disabilitySupportPension()->value => static::governmentBenefits()->value,
            Income::defenceServicePension()->value => static::governmentBenefits()->value,
            Income::familyAllowance()->value => static::governmentBenefits()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Income::class;
    }

    protected static function values(): array
    {
        return [
            'investmentsInterest' => 'investments-interest',
            'investmentsDividends' => 'investments-dividends',
            'rentalIncome' => 'rental-income',
            'selfEmployedBusinessIncome' => 'self-employed-business-income',
            'governmentBenefits' => 'government-benefits',
        ];
    }
}
