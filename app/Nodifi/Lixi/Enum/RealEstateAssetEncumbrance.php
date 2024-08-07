<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self agreement()
 * @method static self buildingManagementStatement()
 * @method static self caveat()
 * @method static self changeOfByLaws()
 * @method static self charge()
 * @method static self conditions()
 * @method static self correctionToRegister()
 * @method static self courtOrder()
 * @method static self covenant()
 * @method static self covenantInGross()
 * @method static self crownGrant()
 * @method static self deed()
 * @method static self disclosureStatement()
 * @method static self easement()
 * @method static self easementInGross()
 * @method static self fiFa()
 * @method static self generalRequest()
 * @method static self heritageSite()
 * @method static self improvementsOffset()
 * @method static self interest()
 * @method static self landTaxCharge()
 * @method static self lease()
 * @method static self leaseholdMortgage()
 * @method static self limitedTitle()
 * @method static self managementOrder()
 * @method static self memorial()
 * @method static self mortgage()
 * @method static self mortgageAmendment()
 * @method static self mortgageChangeOfName()
 * @method static self mortgageDischarge()
 * @method static self mortgageLease()
 * @method static self mortgageTransfer()
 * @method static self noneDisclosed()
 * @method static self notKnown()
 * @method static self notification()
 * @method static self other()
 * @method static self ownerBuilder()
 * @method static self planNotations()
 * @method static self priorityNotice()
 * @method static self production()
 * @method static self removalOfCaveat()
 * @method static self reservation()
 * @method static self restriction()
 * @method static self rightOfWay()
 * @method static self rights()
 * @method static self settlementNotice()
 * @method static self statutoryCharge()
 * @method static self sublease()
 * @method static self transfer()
 * @method static self underlease()
 * @method static self unitTitleSchemeStatement()
 * @method static self variationOfLease()
 * @method static self variationToLease()
 * @method static self vegetationNotice()
 * @method static self vesting()
 * @method static self warrant()
 * @method static self writ()
 * @method static bool isAgreement(int|string $value = null)
 * @method static bool isBuildingManagementStatement(int|string $value = null)
 * @method static bool isCaveat(int|string $value = null)
 * @method static bool isChangeOfByLaws(int|string $value = null)
 * @method static bool isCharge(int|string $value = null)
 * @method static bool isConditions(int|string $value = null)
 * @method static bool isCorrectionToRegister(int|string $value = null)
 * @method static bool isCourtOrder(int|string $value = null)
 * @method static bool isCovenant(int|string $value = null)
 * @method static bool isCovenantInGross(int|string $value = null)
 * @method static bool isCrownGrant(int|string $value = null)
 * @method static bool isDeed(int|string $value = null)
 * @method static bool isDisclosureStatement(int|string $value = null)
 * @method static bool isEasement(int|string $value = null)
 * @method static bool isEasementInGross(int|string $value = null)
 * @method static bool isFiFa(int|string $value = null)
 * @method static bool isGeneralRequest(int|string $value = null)
 * @method static bool isHeritageSite(int|string $value = null)
 * @method static bool isImprovementsOffset(int|string $value = null)
 * @method static bool isInterest(int|string $value = null)
 * @method static bool isLandTaxCharge(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isLeaseholdMortgage(int|string $value = null)
 * @method static bool isLimitedTitle(int|string $value = null)
 * @method static bool isManagementOrder(int|string $value = null)
 * @method static bool isMemorial(int|string $value = null)
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isMortgageAmendment(int|string $value = null)
 * @method static bool isMortgageChangeOfName(int|string $value = null)
 * @method static bool isMortgageDischarge(int|string $value = null)
 * @method static bool isMortgageLease(int|string $value = null)
 * @method static bool isMortgageTransfer(int|string $value = null)
 * @method static bool isNoneDisclosed(int|string $value = null)
 * @method static bool isNotKnown(int|string $value = null)
 * @method static bool isNotification(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnerBuilder(int|string $value = null)
 * @method static bool isPlanNotations(int|string $value = null)
 * @method static bool isPriorityNotice(int|string $value = null)
 * @method static bool isProduction(int|string $value = null)
 * @method static bool isRemovalOfCaveat(int|string $value = null)
 * @method static bool isReservation(int|string $value = null)
 * @method static bool isRestriction(int|string $value = null)
 * @method static bool isRightOfWay(int|string $value = null)
 * @method static bool isRights(int|string $value = null)
 * @method static bool isSettlementNotice(int|string $value = null)
 * @method static bool isStatutoryCharge(int|string $value = null)
 * @method static bool isSublease(int|string $value = null)
 * @method static bool isTransfer(int|string $value = null)
 * @method static bool isUnderlease(int|string $value = null)
 * @method static bool isUnitTitleSchemeStatement(int|string $value = null)
 * @method static bool isVariationOfLease(int|string $value = null)
 * @method static bool isVariationToLease(int|string $value = null)
 * @method static bool isVegetationNotice(int|string $value = null)
 * @method static bool isVesting(int|string $value = null)
 * @method static bool isWarrant(int|string $value = null)
 * @method static bool isWrit(int|string $value = null)
 */
class RealEstateAssetEncumbrance extends Enum
{
    protected static function values(): array
    {
        return [
            'agreement' => 'Agreement',
            'buildingManagementStatement' => 'Building Management Statement',
            'caveat' => 'Caveat',
            'changeOfByLaws' => 'Change of By-Laws',
            'charge' => 'Charge',
            'conditions' => 'Conditions',
            'correctionToRegister' => 'Correction to Register',
            'courtOrder' => 'Court Order',
            'covenant' => 'Covenant',
            'covenantInGross' => 'Covenant in Gross',
            'crownGrant' => 'Crown Grant',
            'deed' => 'Deed',
            'disclosureStatement' => 'Disclosure Statement',
            'easement' => 'Easement',
            'easementInGross' => 'Easement in Gross',
            'fiFa' => 'FiFa',
            'generalRequest' => 'General Request',
            'heritageSite' => 'Heritage Site',
            'improvementsOffset' => 'Improvements Offset',
            'interest' => 'Interest',
            'landTaxCharge' => 'Land Tax Charge',
            'lease' => 'Lease',
            'leaseholdMortgage' => 'Leasehold Mortgage',
            'limitedTitle' => 'Limited Title',
            'managementOrder' => 'Management Order',
            'memorial' => 'Memorial',
            'mortgage' => 'Mortgage',
            'mortgageAmendment' => 'Mortgage Amendment',
            'mortgageChangeOfName' => 'Mortgage Change of Name',
            'mortgageDischarge' => 'Mortgage Discharge',
            'mortgageLease' => 'Mortgage Lease',
            'mortgageTransfer' => 'Mortgage Transfer',
            'noneDisclosed' => 'None Disclosed',
            'notKnown' => 'Not Known',
            'notification' => 'Notification',
            'other' => 'Other',
            'ownerBuilder' => 'Owner Builder',
            'planNotations' => 'Plan Notations',
            'priorityNotice' => 'Priority Notice',
            'production' => 'Production',
            'removalOfCaveat' => 'Removal of Caveat',
            'reservation' => 'Reservation',
            'restriction' => 'Restriction',
            'rightOfWay' => 'Right of Way',
            'rights' => 'Rights',
            'settlementNotice' => 'Settlement Notice',
            'statutoryCharge' => 'Statutory Charge',
            'sublease' => 'Sublease',
            'transfer' => 'Transfer',
            'underlease' => 'Underlease',
            'unitTitleSchemeStatement' => 'Unit Title Scheme Statement',
            'variationOfLease' => 'Variation of Lease',
            'variationToLease' => 'Variation to Lease',
            'vegetationNotice' => 'Vegetation Notice',
            'vesting' => 'Vesting',
            'warrant' => 'Warrant',
            'writ' => 'Writ',
        ];
    }
}
