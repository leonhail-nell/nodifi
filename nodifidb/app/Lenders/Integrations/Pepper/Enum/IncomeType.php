<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Income as NodifiIncome;
use Spatie\Enum\Enum;

/**
 * @method static self centrelink()
 * @method static self childSupport()
 * @method static self dividends()
 * @method static self interest()
 * @method static self other()
 * @method static self pension()
 * @method static self rental()
 * @method static self salary()
 * @method static self superannuation()
 * @method static self trustIncome()
 * @method static bool isCentrelink(int|string $value = null)
 * @method static bool isChildSupport(int|string $value = null)
 * @method static bool isDividends(int|string $value = null)
 * @method static bool isInterest(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPension(int|string $value = null)
 * @method static bool isRental(int|string $value = null)
 * @method static bool isSalary(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isTrustIncome(int|string $value = null)
 */
class IncomeType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiIncome::paygEmployment()->label => static::salary()->value,
            NodifiIncome::selfEmployed()->label => static::salary()->value,
            NodifiIncome::newstart()->label => static::centrelink()->value,
            NodifiIncome::otherBenefits()->label => static::centrelink()->value,
            NodifiIncome::parentingPayments()->label => static::centrelink()->value,
            NodifiIncome::widowsAllowance()->label => static::centrelink()->value,
            NodifiIncome::youthAllowance()->label => static::centrelink()->value,
            NodifiIncome::dividends()->label => static::dividends()->value,
            NodifiIncome::otherInvestment()->label => static::other()->value,
            NodifiIncome::privatePension()->label => static::pension()->value,
            NodifiIncome::rentalIncome()->label => static::rental()->value,
            NodifiIncome::superannuation()->label => static::superannuation()->value,
            NodifiIncome::incomeProtectionPayment()->label => static::other()->value,
            NodifiIncome::otherIncome()->label => static::other()->value,
            NodifiIncome::workersCompensation()->label => static::other()->value,
            NodifiIncome::agePension()->label => static::pension()->value,
            NodifiIncome::carerAllowance()->label => static::centrelink()->value,
            NodifiIncome::childCareBenefit()->label => static::centrelink()->value,
            NodifiIncome::defenceServicePension()->label => static::pension()->value,
            NodifiIncome::disabilitySupportPension()->label => static::pension()->value,
            NodifiIncome::familyAllowance()->label => static::centrelink()->value,
            NodifiIncome::familyTaxBenefit()->label => static::centrelink()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiIncome::class;
    }

    public function canBeJoint(): bool
    {
        return in_array($this, [
            static::rental(),
            static::interest(),
            static::dividends(),
            static::other(),
        ]);
    }

    protected static function values(): array
    {
        return [
            'centrelink' => 'Centrelink',
            'dividends' => 'Dividends',
            'other' => 'Other',
            'pension' => 'Pension',
            'rental' => 'Rental',
            'salary' => 'Salary',
            'superannuation' => 'Superannuation',
        ];
    }
}
