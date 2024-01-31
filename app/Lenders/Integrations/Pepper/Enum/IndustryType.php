<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self accommodationAndFoodServices()
 * @method static self administrativeAndSupportServices()
 * @method static self agricultureForestryAndFishing()
 * @method static self artsAndRecreationServices()
 * @method static self construction()
 * @method static self educationAndTraining()
 * @method static self electricityGasWaterAndWasteServices()
 * @method static self financialAndInsuranceServices()
 * @method static self healthCareAndSocialAssistance()
 * @method static self informationMediaAndTelecommunications()
 * @method static self manufacturing()
 * @method static self mining()
 * @method static self otherServices()
 * @method static self professionalScientificAndTechnicalServices()
 * @method static self publicAdministrationAndSafety()
 * @method static self rentalHiringAndRealEstateServices()
 * @method static self retailTrade()
 * @method static self transportPostalAndWarehousing()
 * @method static self wholesaleTrade()
 * @method static bool isAccommodationAndFoodServices(int|string $value = null)
 * @method static bool isAdministrativeAndSupportServices(int|string $value = null)
 * @method static bool isAgricultureForestryAndFishing(int|string $value = null)
 * @method static bool isArtsAndRecreationServices(int|string $value = null)
 * @method static bool isConstruction(int|string $value = null)
 * @method static bool isEducationAndTraining(int|string $value = null)
 * @method static bool isElectricityGasWaterAndWasteServices(int|string $value = null)
 * @method static bool isFinancialAndInsuranceServices(int|string $value = null)
 * @method static bool isHealthCareAndSocialAssistance(int|string $value = null)
 * @method static bool isInformationMediaAndTelecommunications(int|string $value = null)
 * @method static bool isManufacturing(int|string $value = null)
 * @method static bool isMining(int|string $value = null)
 * @method static bool isOtherServices(int|string $value = null)
 * @method static bool isProfessionalScientificAndTechnicalServices(int|string $value = null)
 * @method static bool isPublicAdministrationAndSafety(int|string $value = null)
 * @method static bool isRentalHiringAndRealEstateServices(int|string $value = null)
 * @method static bool isRetailTrade(int|string $value = null)
 * @method static bool isTransportPostalAndWarehousing(int|string $value = null)
 * @method static bool isWholesaleTrade(int|string $value = null)
 */
class IndustryType extends Enum
{
    protected static function values(): array
    {
        return [
            'accommodationAndFoodServices' => 'ACCOMMODATION AND FOOD SERVICES',
            'administrativeAndSupportServices' => 'ADMINISTRATIVE AND SUPPORT SERVICES',
            'agricultureForestryAndFishing' => 'AGRICULTURE FORESTRY AND FISHING',
            'artsAndRecreationServices' => 'ARTS AND RECREATION SERVICES',
            'construction' => 'CONSTRUCTION',
            'educationAndTraining' => 'EDUCATION AND TRAINING',
            'electricityGasWaterAndWasteServices' => 'ELECTRICITY GAS WATER AND WASTE SERVICES',
            'financialAndInsuranceServices' => 'FINANCIAL AND INSURANCE SERVICES',
            'healthCareAndSocialAssistance' => 'HEALTH CARE AND SOCIAL ASSISTANCE',
            'informationMediaAndTelecommunications' => 'INFORMATION MEDIA AND TELECOMMUNICATIONS',
            'manufacturing' => 'MANUFACTURING',
            'mining' => 'MINING',
            'otherServices' => 'OTHER SERVICES',
            'professionalScientificAndTechnicalServices' => 'PROFESSIONAL, SCIENTIFIC AND TECHNICAL SERVICES',
            'publicAdministrationAndSafety' => 'PUBLIC ADMINISTRATION AND SAFETY',
            'rentalHiringAndRealEstateServices' => 'RENTAL HIRING AND REAL ESTATE SERVICES',
            'retailTrade' => 'RETAIL TRADE',
            'transportPostalAndWarehousing' => 'TRANSPORT, POSTAL AND WAREHOUSING',
            'wholesaleTrade' => 'WHOLESALE TRADE',
        ];
    }
}
