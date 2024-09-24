<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability as NodifiLiability;
use Spatie\Enum\Enum;

/**
 * @method static self childMaintenancePayment()
 * @method static self companyInterest()
 * @method static self contingentLiability()
 * @method static self creditCard()
 * @method static self guarantees()
 * @method static self housingLoan()
 * @method static self leasesHirePurchase()
 * @method static self motorVehicleLoan()
 * @method static self other()
 * @method static self overdraft()
 * @method static self partnershipLiability()
 * @method static self paydayLender()
 * @method static self personalLoan()
 * @method static self rentalPayment()
 * @method static self revolvingLoan()
 * @method static self storeCard()
 * @method static self taxationLiability()
 * @method static bool isChildMaintenancePayment(int|string $value = null)
 * @method static bool isCompanyInterest(int|string $value = null)
 * @method static bool isContingentLiability(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isGuarantees(int|string $value = null)
 * @method static bool isHousingLoan(int|string $value = null)
 * @method static bool isLeaseshirePurchase(int|string $value = null)
 * @method static bool isMotorVehicleLoan(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isPartnershipLiability(int|string $value = null)
 * @method static bool isPaydayLender(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isRentalPayment(int|string $value = null)
 * @method static bool isRevolvingLoan(int|string $value = null)
 * @method static bool isStoreCard(int|string $value = null)
 * @method static bool isTaxationLiability(int|string $value = null)
 */
class LiabilityType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiLiability::novatedLease()->value => static::leasesHirePurchase()->value,
            NodifiLiability::otherAssetLoan()->value => static::other()->value,
            NodifiLiability::interestFreeNonCard()->value => static::other()->value,
            NodifiLiability::payDayLoan()->value => static::paydayLender()->value,
            NodifiLiability::unsecuredPersonalLoan()->value => static::personalLoan()->value,
            NodifiLiability::lineOfCreditSecured()->value => static::revolvingLoan()->value,
            NodifiLiability::mortgageInvestment()->value => static::housingLoan()->value,
            NodifiLiability::mortgageOwnerOccupied()->value => static::housingLoan()->value,
            NodifiLiability::HECSHELP()->value => static::other()->value,
            NodifiLiability::otherLiability()->value => static::childMaintenancePayment()->value,
            NodifiLiability::outstandingTaxation()->value => static::taxationLiability()->value,
            NodifiLiability::creditCard()->value => static::creditCard()->value,
            NodifiLiability::fuelCard()->value => static::other()->value,
            NodifiLiability::lineOfCreditUnsecured()->value => static::revolvingLoan()->value,
            NodifiLiability::overdraft()->value => static::overdraft()->value,
            NodifiLiability::storeCard()->value => static::storeCard()->value,
            NodifiLiability::carLoan()->value => static::motorVehicleLoan()->value,
            NodifiLiability::otherLoan()->value => static::other()->value,
            NodifiLiability::buyNowPayLater()->value => static::other()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'childMaintenancePayment' => 'Child Maintenance Payment',
            'companyInterest' => 'Company Interest',
            'contingentLiability' => 'Contingent Liability',
            'creditCard' => 'Credit Card',
            'guarantees' => 'Guarantees',
            'housingLoan' => 'Housing Loan',
            'leasesHirePurchase' => 'Leases/Hire Purchase',
            'motorVehicleLoan' => 'Motor Vehicle Loan',
            'other' => 'Other',
            'overdraft' => 'Overdraft',
            'partnershipLiability' => 'Partnership Liability',
            'paydayLender' => 'Payday Lender',
            'personalLoan' => 'Personal Loan',
            'rentalPayment' => 'Rental Payment',
            'revolvingLoan' => 'Revolving Loan',
            'storeCard' => 'Store Card',
            'taxationLiability' => 'Taxation Liability',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiLiability::class;
    }
}
