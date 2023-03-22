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

    public static function lenderDefault(): ?Enum
    {
        return static::other();
    }

    public static function map(): array
    {
        return [
            NodifiLiability::novatedLease()->value => static::motorVehicleLoan()->value,
            NodifiLiability::otherAssetLoan()->value => static::loan()->value,
            NodifiLiability::interestFreeNonCard()->value => static::other()->value,
            NodifiLiability::loanAsGuarantor()->value => static::other()->value,
            NodifiLiability::otherLoan()->value => static::loan()->value,
            NodifiLiability::payDayLoan()->value => static::loan()->value,
            NodifiLiability::unsecuredPersonalLoan()->value => static::loan()->value,
            NodifiLiability::lineOfCreditSecured()->value => static::overdraft()->value,
            NodifiLiability::mortgageInvestment()->value => static::mortgage()->value,
            NodifiLiability::mortgageOwnerOccupied()->value => static::mortgage()->value,
            NodifiLiability::HECSHELP()->value => static::other()->value,
            NodifiLiability::otherLiability()->value => static::other()->value,
            NodifiLiability::outstandingTaxation()->value => static::other()->value,
            NodifiLiability::creditCard()->value => static::card()->value,
            NodifiLiability::fuelCard()->value => static::card()->value,
            NodifiLiability::lineOfCreditUnsecured()->value => static::overdraft()->value,
            NodifiLiability::overdraft()->value => static::overdraft()->value,
            NodifiLiability::storeCard()->value => static::card()->value,
            NodifiLiability::carLoan()->value => static::motorVehicleLoan()->value,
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
