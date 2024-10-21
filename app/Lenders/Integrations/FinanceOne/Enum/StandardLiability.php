<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability as Liability;
use Spatie\Enum\Enum;

/**
 * @method static self mortgage()
 * @method static self motorVehicle()
 * @method static self personalLoan()
 * @method static self paydayLoan()
 * @method static self loan()
 * @method static self businessCashLoan()
 * @method static self commercialLoan()
 * @method static self vehicleLoan()
 * @method static self otherLiability()
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isPaydayLoan(int|string $value = null)
 * @method static bool isLoan(int|string $value = null)
 * @method static bool isBusinessCashLoan(int|string $value = null)
 * @method static bool isCommercialLoan(int|string $value = null)
 * @method static bool isVehicleLoan(int|string $value = null)
 * @method static bool isOtherLiability(int|string $value = null)
 */
class StandardLiability extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Liability::mortgageInvestment()->value => static::mortgage()->value,
            Liability::mortgageOwnerOccupied()->value => static::mortgage()->value,
            Liability::carLoan()->value => static::motorVehicle()->value,
            Liability::unsecuredPersonalLoan()->value => static::personalLoan()->value,
            Liability::payDayLoan()->value => static::paydayLoan()->value,
            Liability::otherAssetLoan()->value => static::vehicleLoan()->value,
            Liability::novatedLease()->value => static::otherLiability()->value,
            Liability::interestFreeNonCard()->value => static::otherLiability()->value,
            Liability::loanAsGuarantor()->value => static::otherLiability()->value,
            Liability::otherLoan()->value => static::otherLiability()->value,
            Liability::lineOfCreditSecured()->value => static::otherLiability()->value,
            Liability::HECSHELP()->value => static::otherLiability()->value,
            Liability::outstandingTaxation()->value => static::otherLiability()->value,
            Liability::otherLiability()->value => static::otherLiability()->value,
            Liability::buyNowPayLater()->value => static::otherLiability()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'mortgage' => 'mortgage',
            'motorVehicle' => 'motor_vehicle',
            'personalLoan' => 'personal_loan',
            'paydayLoan' => 'payday_loan',
            'loan' => 'loan',
            'businessCashLoan' => 'business_cash_loan',
            'commercialLoan' => 'commercial_loan',
            'vehicleLoan' => 'vehicle_loan',
            'otherLiability' => 'other_liability',
        ];
    }

    public function nodifiEnum(): string
    {
        return Liability::class;
    }
}
