<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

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

    public static function lenderDefault(): ?Enum
    {
        return static::other();
    }

    public static function map(): array
    {
        return [
            NodifiIncome::PAYGEmployment()->value => static::salary()->value,
            NodifiIncome::selfEmployed()->value => static::salary()->value,
            NodifiIncome::newstart()->value => static::centrelink()->value,
            NodifiIncome::otherBenefits()->value => static::centrelink()->value,
            NodifiIncome::parentingPayments()->value => static::centrelink()->value,
            NodifiIncome::widowsAllowance()->value => static::centrelink()->value,
            NodifiIncome::youthAllowance()->value => static::centrelink()->value,
            NodifiIncome::dividends()->value => static::dividends()->value,
            NodifiIncome::otherInvestment()->value => static::other()->value,
            NodifiIncome::privatePension()->value => static::pension()->value,
            NodifiIncome::rentalIncome()->value => static::rental()->value,
            NodifiIncome::superannuation()->value => static::superannuation()->value,
            NodifiIncome::incomeProtectionPayment()->value => static::other()->value,
            NodifiIncome::otherIncome()->value => static::other()->value,
            NodifiIncome::workersCompensation()->value => static::other()->value,
            NodifiIncome::agePension()->value => static::pension()->value,
            NodifiIncome::carerAllowance()->value => static::centrelink()->value,
            NodifiIncome::childCareBenefit()->value => static::centrelink()->value,
            NodifiIncome::defenceServicePension()->value => static::pension()->value,
            NodifiIncome::disabilitySupportPension()->value => static::pension()->value,
            NodifiIncome::familyAllowance()->value => static::centrelink()->value,
            NodifiIncome::familyTaxBenefit()->value => static::centrelink()->value,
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
