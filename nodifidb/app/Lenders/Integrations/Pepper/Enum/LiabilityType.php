<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability as NodifiLiability;
use Spatie\Enum\Enum;

/**
 * @method static self card()
 * @method static self loan()
 * @method static self mortgage()
 * @method static self motorVehicleLoan()
 * @method static self other()
 * @method static self overdraft()
 * @method static bool isCard(int|string $value = null)
 * @method static bool isLoan(int|string $value = null)
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isMotorVehicleLoan(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 */
class LiabilityType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiLiability::novatedLease()->label => static::motorVehicleLoan()->value,
            NodifiLiability::otherAssetLoan()->label => static::loan()->value,
            NodifiLiability::interestFreeNonCard()->label => static::other()->value,
            NodifiLiability::loanAsGuarantor()->label => static::other()->value,
            NodifiLiability::otherLoan()->label => static::loan()->value,
            NodifiLiability::payDayLoan()->label => static::loan()->value,
            NodifiLiability::unsecuredPersonalLoan()->label => static::loan()->value,
            NodifiLiability::lineOfCreditSecured()->label => static::overdraft()->value,
            NodifiLiability::mortgageInvestment()->label => static::mortgage()->value,
            NodifiLiability::mortgageOwnerOccupied()->label => static::mortgage()->value,
            NodifiLiability::HECSHELP()->label => static::other()->value,
            NodifiLiability::otherLiability()->label => static::other()->value,
            NodifiLiability::outstandingTaxation()->label => static::other()->value,
            NodifiLiability::creditCard()->label => static::card()->value,
            NodifiLiability::fuelCard()->label => static::card()->value,
            NodifiLiability::lineOfCreditUnsecured()->label => static::overdraft()->value,
            NodifiLiability::overdraft()->label => static::overdraft()->value,
            NodifiLiability::storeCard()->label => static::card()->value,
            NodifiLiability::carLoan()->label => static::motorVehicleLoan()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiLiability::class;
    }

    protected static function values(): array
    {
        return [
            'card' => 'Card',
            'loan' => 'Loan',
            'mortgage' => 'Mortgage',
            'motorVehicleLoan' => 'MotorVehicleLoan',
            'other' => 'Other',
            'overdraft' => 'Overdraft',
        ];
    }
}
