<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Income as NodifiIncome;
use Spatie\Enum\Enum;

/**
 * @method static self centrelinkAgeBenefit()
 * @method static self centrelinkCarers()
 * @method static self centrelinkChildSupport()
 * @method static self centrelinkDisability()
 * @method static self centrelinkNewStart()
 * @method static self centrelinkParenting()
 * @method static self centrelinkPartA()
 * @method static self centrelinkPartB()
 * @method static self governmentBenefits()
 * @method static self maternityLeave()
 * @method static self otherIncome()
 * @method static self overtime()
 * @method static self partTime()
 * @method static self pension()
 * @method static self rentalIncome()
 * @method static self salary()
 * @method static self selfEmployed()
 * @method static bool isCentrelinkAgeBenefit(int|string $value = null)
 * @method static bool isCentrelinkCarers(int|string $value = null)
 * @method static bool isCentrelinkChildSupport(int|string $value = null)
 * @method static bool isCentrelinkDisability(int|string $value = null)
 * @method static bool isCentrelinkNewStart(int|string $value = null)
 * @method static bool isCentrelinkParenting(int|string $value = null)
 * @method static bool isCentrelinkPartA(int|string $value = null)
 * @method static bool isCentrelinkPartB(int|string $value = null)
 * @method static bool isGovernmentBenefits(int|string $value = null)
 * @method static bool isMaternityLeave(int|string $value = null)
 * @method static bool isOtherIncome(int|string $value = null)
 * @method static bool isOvertime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isPension(int|string $value = null)
 * @method static bool isRentalIncome(int|string $value = null)
 * @method static bool isSalary(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 */
class IncomeType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiIncome::newstart()->value => static::centrelinkNewStart()->value,
            NodifiIncome::otherBenefits()->value => static::governmentBenefits()->value,
            NodifiIncome::parentingPayments()->value => static::centrelinkParenting()->value,
            NodifiIncome::widowsAllowance()->value => static::governmentBenefits()->value,
            NodifiIncome::youthAllowance()->value => static::governmentBenefits()->value,
            NodifiIncome::dividends()->value => static::otherIncome()->value,
            NodifiIncome::otherInvestment()->value => static::otherIncome()->value,
            NodifiIncome::privatePension()->value => static::pension()->value,
            NodifiIncome::rentalIncome()->value => static::rentalIncome()->value,
            NodifiIncome::superannuation()->value => static::otherIncome()->value,
            NodifiIncome::incomeProtectionPayment()->value => static::otherIncome()->value,
            NodifiIncome::otherIncome()->value => static::otherIncome()->value,
            NodifiIncome::workersCompensation()->value => static::salary()->value,
            NodifiIncome::agePension()->value => static::centrelinkAgeBenefit()->value,
            NodifiIncome::carerAllowance()->value => static::centrelinkCarers()->value,
            NodifiIncome::childCareBenefit()->value => static::governmentBenefits()->value,
            NodifiIncome::defenceServicePension()->value => static::pension()->value,
            NodifiIncome::disabilitySupportPension()->value => static::pension()->value,
            NodifiIncome::familyAllowance()->value => static::governmentBenefits()->value,
            NodifiIncome::familyTaxBenefit()->value => static::centrelinkPartA()->value,
            NodifiIncome::selfEmployed()->value => static::selfEmployed()->value,
            NodifiIncome::businessIncome()->value => static::selfEmployed()->value,
            NodifiIncome::PAYGEmployment()->value => static::salary()->value,
            NodifiIncome::companyDirector()->value => static::selfEmployed()->value,
            NodifiIncome::childSupport()->value => static::centrelinkChildSupport()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'centrelinkAgeBenefit' => 'Centrelink\Age Benefit',
            'centrelinkCarers' => 'Centrelink\Carers',
            'centrelinkChildSupport' => 'Centrelink\Child Support',
            'centrelinkDisability' => 'Centrelink\Disability',
            'centrelinkNewStart' => 'Centrelink\New Start',
            'centrelinkParenting' => 'Centrelink\Parenting',
            'centrelinkPartA' => 'Centrelink\Part A',
            'centrelinkPartB' => 'Centrelink\Part B',
            'governmentBenefits' => 'Government Benefits',
            'maternityLeave' => 'Maternity Leave',
            'otherIncome' => 'Other Income',
            'overtime' => 'Overtime',
            'partTime' => 'Part Time',
            'pension' => 'Pension',
            'rentalIncome' => 'Rental Income',
            'salary' => 'Salary',
            'selfEmployed' => 'Self Employed',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiIncome::class;
    }
}
