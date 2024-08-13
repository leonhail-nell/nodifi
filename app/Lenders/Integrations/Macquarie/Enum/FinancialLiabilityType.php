<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability as NodifiLiability;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self homePropertyLoan()
 * @method static self investmentPropertyLoan()
 * @method static self marginLoan()
 * @method static self motorVehicleLoan()
 * @method static self recreationalAssetLoan()
 * @method static self plantAndEquipmentLoan()
 * @method static self investmentLoan()
 * @method static self personalLoan()
 * @method static self creditCard()
 * @method static self overdraft()
 * @method static self debtAgreement()
 * @method static self taxDebt()
 * @method static bool isHomePropertyLoan(int|string $value = null)
 * @method static bool isInvestmentPropertyLoan(int|string $value = null)
 * @method static bool isMarginLoan(int|string $value = null)
 * @method static bool isMotorVehicleLoan(int|string $value = null)
 * @method static bool isRecreationalAssetLoan(int|string $value = null)
 * @method static bool isPlantAndEquipmentLoan(int|string $value = null)
 * @method static bool isInvestmentLoan(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isDebtAgreement(int|string $value = null)
 * @method static bool isTaxDebt(int|string $value = null)
 */
class FinancialLiabilityType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiLiability::creditCard()->value => static::creditCard()->value,
            NodifiLiability::fuelCard()->value => static::creditCard()->value,
            NodifiLiability::lineOfCreditUnsecured()->value => static::creditCard()->value,
            NodifiLiability::overdraft()->value => static::overdraft()->value,
            NodifiLiability::storeCard()->value => static::creditCard()->value,
            NodifiLiability::carLoan()->value => static::motorVehicleLoan()->value,
            NodifiLiability::novatedLease()->value => static::motorVehicleLoan()->value,
            NodifiLiability::otherAssetLoan()->value => static::recreationalAssetLoan()->value,
            NodifiLiability::interestFreeNonCard()->value => static::personalLoan()->value,
            NodifiLiability::otherAssetLoan()->value => static::personalLoan()->value,
            NodifiLiability::payDayLoan()->value => static::personalLoan()->value,
            NodifiLiability::unsecuredPersonalLoan()->value => static::personalLoan()->value,
            NodifiLiability::lineOfCreditSecured()->value => static::investmentLoan()->value,
            NodifiLiability::mortgageInvestment()->value => static::investmentPropertyLoan()->value,
            NodifiLiability::mortgageOwnerOccupied()->value => static::homePropertyLoan()->value,
            NodifiLiability::otherLiability()->value => static::personalLoan()->value,
            NodifiLiability::outstandingTaxation()->value => static::taxDebt()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'homePropertyLoan' => 'HOME_PROPERTY_LOAN',
            'investmentPropertyLoan' => 'INVESTMENT_PROPERTY_LOAN',
            'marginLoan' => 'MARGIN_LOAN',
            'motorVehicleLoan' => 'MOTOR_VEHICLE_LOAN',
            'recreationalAssetLoan' => 'RECREATIONAL_ASSET_LOAN',
            'plantAndEquipmentLoan' => 'PLANT_AND_EQUIPMENT_LOAN',
            'investmentLoan' => 'INVESTMENT_LOAN',
            'personalLoan' => 'PERSONAL_LOAN',
            'creditCard' => 'CREDIT_CARD',
            'overdraft' => 'OVERDRAFT',
            'debtAgreement' => 'DEBT_AGREEMENT',
            'taxDebt' => 'TAX_DEBT',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiLiability::class;
    }
}
