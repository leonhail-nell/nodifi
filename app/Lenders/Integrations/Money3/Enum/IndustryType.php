<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self benefits()
 * @method static self accounting()
 * @method static self agricultureAndNonPetrolNaturalResourceExtraction()
 * @method static self broadcastingPrintingAndPublishing()
 * @method static self brokers()
 * @method static self buildingSupplyRetail()
 * @method static self businessServices()
 * @method static self consulting()
 * @method static self consumerServices()
 * @method static self design()
 * @method static self directionAndCreativeManagement()
 * @method static self distributorsDispatchersAndProcessors()
 * @method static self durableManufacturing()
 * @method static self eatingAndDrinkingPlaces()
 * @method static self entertainmentRetail()
 * @method static self equipmentRentalAndLeasing()
 * @method static self financial()
 * @method static self foodAndTobaccoProcessing()
 * @method static self inboundCapitalIntensiveProcessing()
 * @method static self inboundRepairServices()
 * @method static self insurance()
 * @method static self legalServices()
 * @method static self newIndustry()
 * @method static self nonDurableMerchandiseRetail()
 * @method static self outboundConsumerServices()
 * @method static self petrochemicalExtractionAndDistribution()
 * @method static self serviceRetail()
 * @method static self sigAffiliations()
 * @method static self socialServices()
 * @method static self specialOutboundTradeContractors()
 * @method static self specialtyRealty()
 * @method static self transportation()
 * @method static self utilityCreationAndDistribution()
 * @method static self vehicleRetail()
 * @method static self wholesale()
 * @method static bool isBenefits(int|string $value = null)
 * @method static bool isAccounting(int|string $value = null)
 * @method static bool isAgricultureAndNonPetrolNaturalResourceExtraction(int|string $value = null)
 * @method static bool isBroadcastingPrintingAndPublishing(int|string $value = null)
 * @method static bool isBrokers(int|string $value = null)
 * @method static bool isBuildingSupplyRetail(int|string $value = null)
 * @method static bool isBusinessServices(int|string $value = null)
 * @method static bool isConsulting(int|string $value = null)
 * @method static bool isConsumerServices(int|string $value = null)
 * @method static bool isDesign(int|string $value = null)
 * @method static bool isDirectionAndCreativeManagement(int|string $value = null)
 * @method static bool isDistributorsDispatchersAndProcessors(int|string $value = null)
 * @method static bool isDurableManufacturing(int|string $value = null)
 * @method static bool isEatingAndDrinkingPlaces(int|string $value = null)
 * @method static bool isEntertainmentRetail(int|string $value = null)
 * @method static bool isEquipmentRentalAndLeasing(int|string $value = null)
 * @method static bool isFinancial(int|string $value = null)
 * @method static bool isFoodAndTobaccoProcessing(int|string $value = null)
 * @method static bool isInboundCapitalIntensiveProcessing(int|string $value = null)
 * @method static bool isInboundRepairServices(int|string $value = null)
 * @method static bool isInsurance(int|string $value = null)
 * @method static bool isLegalServices(int|string $value = null)
 * @method static bool isNewIndustry(int|string $value = null)
 * @method static bool isNondurableMerchandiseRetail(int|string $value = null)
 * @method static bool isOutboundConsumerServices(int|string $value = null)
 * @method static bool isPetrochemicalExtractionAndDistribution(int|string $value = null)
 * @method static bool isServiceRetail(int|string $value = null)
 * @method static bool isSigAffiliations(int|string $value = null)
 * @method static bool isSocialServices(int|string $value = null)
 * @method static bool isSpecialOutboundTradeContractors(int|string $value = null)
 * @method static bool isSpecialtyRealty(int|string $value = null)
 * @method static bool isTransportation(int|string $value = null)
 * @method static bool isUtilityCreationAndDistribution(int|string $value = null)
 * @method static bool isVehicleRetail(int|string $value = null)
 * @method static bool isWholesale(int|string $value = null)
 */
class IndustryType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'benefits' => 'Benefits',
            'accounting' => 'Accounting',
            'agricultureAndNonPetrolNaturalResourceExtraction' => 'Agriculture and Non_petrol Natural Resource Extraction',
            'broadcastingPrintingAndPublishing' => 'Broadcasting Printing and Publishing',
            'brokers' => 'Brokers',
            'buildingSupplyRetail' => 'Building Supply Retail',
            'businessServices' => 'Business Services',
            'consulting' => 'Consulting',
            'consumerServices' => 'Consumer Services',
            'design' => 'Design',
            'directionAndCreativeManagement' => 'Direction and Creative Management',
            'distributorsDispatchersAndProcessors' => 'Distributors, Dispatchers and Processors',
            'durableManufacturing' => 'Durable Manufacturing',
            'eatingAndDrinkingPlaces' => 'Eating and Drinking Places',
            'entertainmentRetail' => 'Entertainment Retail',
            'equipmentRentalAndLeasing' => 'Equipment Rental and Leasing',
            'financial' => 'Financial',
            'foodAndTobaccoProcessing' => 'Food and Tobacco Processing',
            'inboundCapitalIntensiveProcessing' => 'Inbound Capital Intensive Processing',
            'inboundRepairServices' => 'Inbound Repair Services',
            'insurance' => 'Insurance',
            'legalServices' => 'Legal Services',
            'newIndustry' => 'New Industry',
            'nonDurableMerchandiseRetail' => 'Non_Durable Merchandise Retail',
            'outboundConsumerServices' => 'Outbound Consumer Services',
            'petrochemicalExtractionAndDistribution' => 'Petrochemical Extraction and Distribution',
            'serviceRetail' => 'Service Retail',
            'sigAffiliations' => 'SIG Affiliations',
            'socialServices' => 'Social Services',
            'specialOutboundTradeContractors' => 'Special Outbound Trade Contractors',
            'specialtyRealty' => 'Specialty Realty',
            'transportation' => 'Transportation',
            'utilityCreationAndDistribution' => 'Utility Creation and Distribution',
            'vehicleRetail' => 'Vehicle Retail',
            'wholesale' => 'Wholesale',
        ];
    }
}
