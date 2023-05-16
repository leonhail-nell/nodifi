<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability as NodifiLiabilityKind;
use Spatie\Enum\Enum;

/**
 * @method static self homeLoan()
 * @method static self personalLoan()
 * @method static self taxDebt()
 * @method static self familyMembers()
 * @method static self carFinance()
 * @method static self afterpay()
 * @method static self other()
 * @method static bool isHomeLoan(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isTaxDebt(int|string $value = null)
 * @method static bool isFamilyMembers(int|string $value = null)
 * @method static bool isCarFinance(int|string $value = null)
 * @method static bool isAfterpay(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class LoanType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiLiabilityKind::mortgageInvestment()->value => static::homeLoan()->value,
            NodifiLiabilityKind::mortgageOwnerOccupied()->value => static::homeLoan()->value,
            NodifiLiabilityKind::otherAssetLoan()->value => static::personalLoan()->value,
            NodifiLiabilityKind::unsecuredPersonalLoan()->value => static::personalLoan()->value,
            NodifiLiabilityKind::outstandingTaxation()->value => static::taxDebt()->value,
            NodifiLiabilityKind::novatedLease()->value => static::carFinance()->value,
            NodifiLiabilityKind::interestFreeNonCard()->value => static::other()->value,
            NodifiLiabilityKind::loanAsGuarantor()->value => static::other()->value,
            NodifiLiabilityKind::otherLoan()->value => static::other()->value,
            NodifiLiabilityKind::payDayLoan()->value => static::other()->value,
            NodifiLiabilityKind::lineOfCreditSecured()->value => static::other()->value,
            NodifiLiabilityKind::HECSHELP()->value => static::other()->value,
            NodifiLiabilityKind::otherLiability()->value => static::other()->value,
            NodifiLiabilityKind::creditCard()->value => static::other()->value,
            NodifiLiabilityKind::fuelCard()->value => static::other()->value,
            NodifiLiabilityKind::lineOfCreditUnsecured()->value => static::other()->value,
            NodifiLiabilityKind::overdraft()->value => static::other()->value,
            NodifiLiabilityKind::storeCard()->value => static::other()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiLiabilityKind::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'homeLoan' => 'home loan',
            'personalLoan' => 'personal loan',
            'taxDebt' => 'tax debt',
            'familyMembers' => 'family members',
            'carFinance' => 'car finance',
            'afterpay' => 'afterpay',
            'other' => 'other',
        ];
    }
}
