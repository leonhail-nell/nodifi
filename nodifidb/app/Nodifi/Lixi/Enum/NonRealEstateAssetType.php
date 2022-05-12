<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self agricultural()
 * @method static self aircraft()
 * @method static self cleaning()
 * @method static self earthMoving,MiningandConstruction()
 * @method static self financialAsset()
 * @method static self hospitalityandLeisure()
 * @method static self iTandAVEquipment()
 * @method static self materialsHandlingandLifting()
 * @method static self medical()
 * @method static self mobileComputing()
 * @method static self motorVehicleandTransport()
 * @method static self officeEquipment()
 * @method static self other()
 * @method static self plant,EquipmentandIndustrial()
 * @method static self toolsofTrade()
 * @method static self watercraft()
 *
 * @method static self isAgricultural(int|string $value = null)
 * @method static self isAircraft(int|string $value = null)
 * @method static self isCleaning(int|string $value = null)
 * @method static self isEarthMoving,MiningandConstruction(int|string $value = null)
 * @method static self isFinancialAsset(int|string $value = null)
 * @method static self isHospitalityandLeisure(int|string $value = null)
 * @method static self isITandAVEquipment(int|string $value = null)
 * @method static self isMaterialsHandlingandLifting(int|string $value = null)
 * @method static self isMedical(int|string $value = null)
 * @method static self isMobileComputing(int|string $value = null)
 * @method static self isMotorVehicleandTransport(int|string $value = null)
 * @method static self isOfficeEquipment(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPlant,EquipmentandIndustrial(int|string $value = null)
 * @method static self isToolsofTrade(int|string $value = null)
 * @method static self isWatercraft(int|string $value = null)
 */
class NonRealEstateAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'agricultural' => 'Agricultural',
            'aircraft' => 'Aircraft',
            'cleaning' => 'Cleaning',
            'earthMoving,MiningandConstruction' => 'Earth Moving, Mining and Construction',
            'financialAsset' => 'Financial Asset',
            'hospitalityandLeisure' => 'Hospitality and Leisure',
            'iTandAVEquipment' => 'IT and AV Equipment',
            'materialsHandlingandLifting' => 'Materials Handling and Lifting',
            'medical' => 'Medical',
            'mobileComputing' => 'Mobile Computing',
            'motorVehicleandTransport' => 'Motor Vehicle and Transport',
            'officeEquipment' => 'Office Equipment',
            'other' => 'Other',
            'plant,EquipmentandIndustrial' => 'Plant, Equipment and Industrial',
            'toolsofTrade' => 'Tools of Trade',
            'watercraft' => 'Watercraft',
        ];
    }
}
