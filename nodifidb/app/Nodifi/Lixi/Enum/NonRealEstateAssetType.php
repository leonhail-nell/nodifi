<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self agricultural()
 * @method static self aircraft()
 * @method static self cleaning()
 * @method static self earthMoving,MiningAndConstruction()
 * @method static self financialAsset()
 * @method static self hospitalityAndLeisure()
 * @method static self ITAndAVEquipment()
 * @method static self materialsHandlingAndLifting()
 * @method static self medical()
 * @method static self mobileComputing()
 * @method static self motorVehicleAndTransport()
 * @method static self officeEquipment()
 * @method static self other()
 * @method static self plant,EquipmentAndIndustrial()
 * @method static self toolsOfTrade()
 * @method static self watercraft()
 *
 * @method static bool isAgricultural(int|string $value = null)
 * @method static bool isAircraft(int|string $value = null)
 * @method static bool isCleaning(int|string $value = null)
 * @method static bool isEarthMoving,MiningAndConstruction(int|string $value = null)
 * @method static bool isFinancialAsset(int|string $value = null)
 * @method static bool isHospitalityAndLeisure(int|string $value = null)
 * @method static bool isITAndAVEquipment(int|string $value = null)
 * @method static bool isMaterialsHandlingAndLifting(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isMobileComputing(int|string $value = null)
 * @method static bool isMotorVehicleAndTransport(int|string $value = null)
 * @method static bool isOfficeEquipment(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPlant,EquipmentAndIndustrial(int|string $value = null)
 * @method static bool isToolsOfTrade(int|string $value = null)
 * @method static bool isWatercraft(int|string $value = null)
 */
class NonRealEstateAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'agricultural' => 'Agricultural',
            'aircraft' => 'Aircraft',
            'cleaning' => 'Cleaning',
            'earthMoving,MiningAndConstruction' => 'Earth Moving, Mining and Construction',
            'financialAsset' => 'Financial Asset',
            'hospitalityAndLeisure' => 'Hospitality and Leisure',
            'materialsHandlingAndLifting' => 'Materials Handling and Lifting',
            'medical' => 'Medical',
            'mobileComputing' => 'Mobile Computing',
            'motorVehicleAndTransport' => 'Motor Vehicle and Transport',
            'officeEquipment' => 'Office Equipment',
            'other' => 'Other',
            'plant,EquipmentAndIndustrial' => 'Plant, Equipment and Industrial',
            'toolsOfTrade' => 'Tools of Trade',
            'watercraft' => 'Watercraft',
        ];
    }
}
