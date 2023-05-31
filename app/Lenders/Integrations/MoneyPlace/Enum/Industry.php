<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self accounting()
 * @method static self administrationOfficeSupport()
 * @method static self advertisingArtsMedia()
 * @method static self bankingFinancialServices()
 * @method static self customerServiceCallCentre()
 * @method static self ceoGeneralManagement()
 * @method static self communityServicesDevelopment()
 * @method static self construction()
 * @method static self consultingStrategy()
 * @method static self designArchitecture()
 * @method static self educationTraining()
 * @method static self engineering()
 * @method static self farmingAnimalsConservation()
 * @method static self governmentDefence()
 * @method static self healthcareMedical()
 * @method static self hospitalityTourism()
 * @method static self humanResourcesRecruitment()
 * @method static self informationCommunicationTechnology()
 * @method static self insuranceSuperannuation()
 * @method static self legal()
 * @method static self manufacturingTransportLogistics()
 * @method static self marketingCommunications()
 * @method static self miningResourcesEnergy()
 * @method static self realEstateProperty()
 * @method static self retailConsumerProducts()
 * @method static self sales()
 * @method static self scienceTechnology()
 * @method static self sportRecreation()
 * @method static self tradesServices()
 * @method static self homeDuties()
 * @method static self retired()
 * @method static self student()
 * @method static bool isAcounting(int|string $value = null)
 * @method static bool isAdministrationOfficeSupport(int|string $value = null)
 * @method static bool isAdvertisingArtsMedia(int|string $value = null)
 * @method static bool isBankingFinancialServices(int|string $value = null)
 * @method static bool isCustomerServiceCallCentre(int|string $value = null)
 * @method static bool isCeoGeneralManagement(int|string $value = null)
 * @method static bool isCommunityServicesDevelopment(int|string $value = null)
 * @method static bool isConstruction(int|string $value = null)
 * @method static bool isConsultingStrategy(int|string $value = null)
 * @method static bool isDesignArchitecture(int|string $value = null)
 * @method static bool isEducationTraining(int|string $value = null)
 * @method static bool isEngineering(int|string $value = null)
 * @method static bool isFarmingAnimalsConservation(int|string $value = null)
 * @method static bool isGovernmentDefence(int|string $value = null)
 * @method static bool isHealthcareMedical(int|string $value = null)
 * @method static bool isHospitalityTourism(int|string $value = null)
 * @method static bool isHumanResourcesRecruitment(int|string $value = null)
 * @method static bool isInformationCommunicationTechnology(int|string $value = null)
 * @method static bool isInsuranceSuperannuation(int|string $value = null)
 * @method static bool isLegal(int|string $value = null)
 * @method static bool isManufacturingTransportLogistics(int|string $value = null)
 * @method static bool isMarketingCommunications(int|string $value = null)
 * @method static bool isMiningResourcesEnergy(int|string $value = null)
 * @method static bool isRealEstateProperty(int|string $value = null)
 * @method static bool isRetailConsumerProducts(int|string $value = null)
 * @method static bool sales(int|string $value = null)
 * @method static bool isScienceTechnology(int|string $value = null)
 * @method static bool isSportRecreation(int|string $value = null)
 * @method static bool isTradesServices(int|string $value = null)
 * @method static bool isHomeDuties(int|string $value = null)
 * @method static bool isRetired(int|string $value = null)
 * @method static bool isStudent(int|string $value = null)
 */
class Industry extends Enum
{
    protected static function values(): array
    {
        return [
            'administrationOfficeSupport' => 'administration & office support',
            'advertisingArtsMedia' => 'advertising arts & media',
            'bankingFinancialServices' => 'banking & financial services',
            'customerServiceCallCentre' => 'customer service & call centre',
            'ceoGeneralManagement' => 'ceo & general management',
            'communityServicesDevelopment' => 'community services & development',
            'consultingStrategy' => 'consulting & strategy',
            'designArchitecture' => 'design & architecture',
            'educationTraining' => 'education & training',
            'farmingAnimalsConservation' => 'farming animals & conservation',
            'governmentDefence' => 'government & defence',
            'healthcareMedical' => 'healthcare & medical',
            'hospitalityTourism' => 'hospitality & tourism',
            'humanResourcesRecruitment' => 'human resources & recruitment',
            'informationCommunicationTechnology' => 'information & communication technology',
            'insuranceSuperannuation' => 'insurance & superannuation',
            'manufacturingTransportLogistics' => 'manufacturing transport & logistics',
            'marketingCommunications' => 'marketing & communications',
            'miningResourcesEnergy' => 'mining resources & energy',
            'realEstateProperty' => 'real estate & property',
            'retailConsumerProducts' => 'retail & consumer products',
            'scienceTechnology' => 'science & technology',
            'sportRecreation' => 'sport & recreation',
            'tradesServices' => 'trades & services',
            'homeDuties' => 'home duties',
        ];
    }
}
