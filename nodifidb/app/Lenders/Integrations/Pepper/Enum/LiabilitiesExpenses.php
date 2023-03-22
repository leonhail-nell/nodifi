<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Expense as NodifiExpense;
use Spatie\Enum\Enum;

/**
 * @method static self card()
 * @method static self educationLoan()
 * @method static self investmentProperties()
 * @method static self loan()
 * @method static self mortgage()
 * @method static self motorVehicleLoan()
 * @method static self other()
 * @method static self overdraft()
 * @method static bool isCard(int|string $value = null)
 * @method static bool isEducationLoan(int|string $value = null)
 * @method static bool isInvestmentProperties(int|string $value = null)
 * @method static bool isLoan(int|string $value = null)
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isRenter(int|string $value = null)
 * @method static bool isMotorVehicleLoan(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 */
class LiabilitiesExpenses extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiExpense::creditCard()->value => static::card()->value,
            NodifiExpense::fuelCard()->value => static::card()->value,
            NodifiExpense::lineOfCreditUnsecured()->value => static::overdraft()->value,
            NodifiExpense::overdraft()->value => static::overdraft()->value,
            NodifiExpense::storeCard()->value => static::card()->value,
            NodifiExpense::carLoan()->value => static::motorVehicleLoan()->value,
            NodifiExpense::equipmentFinance()->value => static::motorVehicleLoan()->value,
            NodifiExpense::novatedLease()->value => static::motorVehicleLoan()->value,
            NodifiExpense::otherAssetLoan()->value => static::motorVehicleLoan()->value,
            NodifiExpense::interestFreeFinance()->value => static::loan()->value,
            NodifiExpense::loanAsGuarantor()->value => static::loan()->value,
            NodifiExpense::otherLoan()->value => static::loan()->value,
            NodifiExpense::payDayLoan()->value => static::loan()->value,
            NodifiExpense::unsecuredPersonalLoan()->value => static::loan()->value,
            NodifiExpense::lineOfCreditSecured()->value => static::investmentProperties()->value,
            NodifiExpense::mortgageInvestment()->value => static::investmentProperties()->value,
            NodifiExpense::otherExpense()->value => static::other()->value,
            NodifiExpense::HECSHelp()->value => static::educationLoan()->value,
            NodifiExpense::outstandingTaxation()->value => static::other()->value,
            NodifiExpense::mortgageOwnerOccupied()->value => static::mortgage()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiExpense::class;
    }

    protected static function values(): array
    {
        return [
            'card' => 'Card',
            'educationLoan' => 'EducationLoan',
            'investmentProperties' => 'InvestmentProperties',
            'loan' => 'Loan',
            'mortgage' => 'Mortgage',
            'motorVehicleLoan' => 'MotorVehicleLoan',
            'other' => 'Other',
            'overdraft' => 'Overdraft',
        ];
    }
}
