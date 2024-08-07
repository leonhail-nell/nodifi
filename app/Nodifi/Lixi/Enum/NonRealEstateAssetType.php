<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self agricultural()
 * @method static self aircraft()
 * @method static self business()
 * @method static self cleaning()
 * @method static self earthMovingMiningAndConstruction()
 * @method static self financialAsset()
 * @method static self hospitalityAndLeisure()
 * @method static self ITAndAVEquipment()
 * @method static self licence()
 * @method static self materialsHandlingAndLifting()
 * @method static self medical()
 * @method static self mobileComputing()
 * @method static self motorVehicleAndTransport()
 * @method static self officeEquipment()
 * @method static self other()
 * @method static self plantEquipmentAndIndustrial()
 * @method static self toolsOfTrade()
 * @method static self waterRights()
 * @method static self watercraft()
 * @method static bool isAgricultural(int|string $value = null)
 * @method static bool isAircraft(int|string $value = null)
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isCleaning(int|string $value = null)
 * @method static bool isEarthMovingMiningAndConstruction(int|string $value = null)
 * @method static bool isFinancialAsset(int|string $value = null)
 * @method static bool isHospitalityAndLeisure(int|string $value = null)
 * @method static bool isITAndAVEquipment(int|string $value = null)
 * @method static bool isLicence(int|string $value = null)
 * @method static bool isMaterialsHandlingAndLifting(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isMobileComputing(int|string $value = null)
 * @method static bool isMotorVehicleAndTransport(int|string $value = null)
 * @method static bool isOfficeEquipment(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPlantEquipmentAndIndustrial(int|string $value = null)
 * @method static bool isToolsOfTrade(int|string $value = null)
 * @method static bool isWaterRights(int|string $value = null)
 * @method static bool isWatercraft(int|string $value = null)
 */
class NonRealEstateAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'agricultural' => 'Agricultural',
            'aircraft' => 'Aircraft',
            'business' => 'Business',
            'cleaning' => 'Cleaning',
            'earthMovingMiningAndConstruction' => 'Earth Moving, Mining and Construction',
            'financialAsset' => 'Financial Asset',
            'hospitalityAndLeisure' => 'Hospitality and Leisure',
            'ITAndAVEquipment' => 'IT And AV Equipment',
            'licence' => 'Licence',
            'materialsHandlingAndLifting' => 'Materials Handling and Lifting',
            'medical' => 'Medical',
            'mobileComputing' => 'Mobile Computing',
            'motorVehicleAndTransport' => 'Motor Vehicle and Transport',
            'officeEquipment' => 'Office Equipment',
            'other' => 'Other',
            'plantEquipmentAndIndustrial' => 'Plant, Equipment and Industrial',
            'toolsOfTrade' => 'Tools of Trade',
            'waterRights' => 'Water Rights',
            'watercraft' => 'Watercraft',
        ];
    }

    public function element(): ?string
    {
        return [
            'agricultural' => 'agriculturalAsset',
            'aircraft' => 'aircraft',
            'business' => 'business',
            'cleaning' => 'cleaningEquipment',
            'earthMovingMiningAndConstruction' => 'earthMovingMiningAndConstruction',
            'financialAsset' => 'financialAsset',
            'hospitalityAndLeisure' => 'hospitalityAndLeisure',
            'ITAndAVEquipment' => 'ITAndAVEquipment',
            'licence' => 'licence',
            'materialsHandlingAndLifting' => 'materialsHandlingAndLifting',
            'medical' => 'medicalEquipment',
            'mobileComputing' => 'mobileComputing',
            'motorVehicleAndTransport' => 'motorVehicle',
            'officeEquipment' => 'officeEquipment',
            'other' => 'otherAsset',
            'plantEquipmentAndIndustrial' => 'plantEquipmentAndIndustrial',
            'toolsOfTrade' => 'toolsOfTrade',
            'waterRights' => 'waterRights',
            'watercraft' => 'watercraft',
        ][$this->label] ?? null;
    }
}
