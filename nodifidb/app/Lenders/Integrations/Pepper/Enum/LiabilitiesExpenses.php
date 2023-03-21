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
            NodifiExpense::creditCard()->label => static::card()->value,
            NodifiExpense::fuelCard()->label => static::card()->value,
            NodifiExpense::lineOfCreditUnsecured()->label => static::overdraft()->value,
            NodifiExpense::overdraft()->label => static::overdraft()->value,
            NodifiExpense::storeCard()->label => static::card()->value,
            NodifiExpense::carLoan()->label => static::motorVehicleLoan()->value,
            NodifiExpense::equipmentFinance()->label => static::motorVehicleLoan()->value,
            NodifiExpense::novatedLease()->label => static::motorVehicleLoan()->value,
            NodifiExpense::otherAssetLoan()->label => static::motorVehicleLoan()->value,
            NodifiExpense::interestFreeFinance()->label => static::loan()->value,
            NodifiExpense::loanAsGuarantor()->label => static::loan()->value,
            NodifiExpense::otherLoan()->label => static::loan()->value,
            NodifiExpense::payDayLoan()->label => static::loan()->value,
            NodifiExpense::unsecuredPersonalLoan()->label => static::loan()->value,
            NodifiExpense::lineOfCreditSecured()->label => static::investmentProperties()->value,
            NodifiExpense::mortgageInvestment()->label => static::investmentProperties()->value,
            NodifiExpense::otherExpense()->label => static::other()->value,
            NodifiExpense::HECSHelp()->label => static::educationLoan()->value,
            NodifiExpense::outstandingTaxation()->label => static::other()->value,
            NodifiExpense::mortgageOwnerOccupied()->label => static::mortgage()->value,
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
