<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self arboristAndLandscapingEquipment()
 * @method static self butchersPlant()
 * @method static self cleaning()
 * @method static self compressors()
 * @method static self engine()
 * @method static self engineeringMachine()
 * @method static self fitout()
 * @method static self generator()
 * @method static self heatingAndCooling()
 * @method static self hotWaterPlant()
 * @method static self lightingPlant()
 * @method static self manufacturingAndMachining()
 * @method static self other()
 * @method static self photoProcessPlant()
 * @method static self powerMeteringEquipment()
 * @method static self printingPress()
 * @method static self pump()
 * @method static self sewingMachine()
 * @method static self solarDCInverters()
 * @method static self solarRooftopPV()
 * @method static self woodWorkingPlant()
 *
 * @method static bool isArboristAndLandscapingEquipment(int|string $value = null)
 * @method static bool isButchersPlant(int|string $value = null)
 * @method static bool isCleaning(int|string $value = null)
 * @method static bool isCompressors(int|string $value = null)
 * @method static bool isEngine(int|string $value = null)
 * @method static bool isEngineeringMachine(int|string $value = null)
 * @method static bool isFitout(int|string $value = null)
 * @method static bool isGenerator(int|string $value = null)
 * @method static bool isHeatingAndCooling(int|string $value = null)
 * @method static bool isHotWaterPlant(int|string $value = null)
 * @method static bool isLightingPlant(int|string $value = null)
 * @method static bool isManufacturingAndMachining(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPhotoProcessPlant(int|string $value = null)
 * @method static bool isPowerMeteringEquipment(int|string $value = null)
 * @method static bool isPrintingPress(int|string $value = null)
 * @method static bool isPump(int|string $value = null)
 * @method static bool isSewingMachine(int|string $value = null)
 * @method static bool isSolarDCInverters(int|string $value = null)
 * @method static bool isSolarRooftopPV(int|string $value = null)
 * @method static bool isWoodWorkingPlant(int|string $value = null)
 */
class PlantEquipmentAndIndustrialType extends Enum
{
    protected static function values(): array
    {
        return [
            'arboristAndLandscapingEquipment' => 'Arborist and Landscaping Equipment',
            'butchersPlant' => 'Butchers Plant',
            'cleaning' => 'Cleaning',
            'compressors' => 'Compressors',
            'engine' => 'Engine',
            'engineeringMachine' => 'Engineering Machine',
            'fitout' => 'Fitout',
            'generator' => 'Generator',
            'heatingAndCooling' => 'Heating and Cooling',
            'hotWaterPlant' => 'Hot Water Plant',
            'lightingPlant' => 'Lighting Plant',
            'manufacturingAndMachining' => 'Manufacturing and Machining',
            'other' => 'Other',
            'photoProcessPlant' => 'Photo Process Plant',
            'powerMeteringEquipment' => 'Power Metering Equipment',
            'printingPress' => 'Printing Press',
            'pump' => 'Pump',
            'sewingMachine' => 'Sewing Machine',
            'solarDCInverters' => 'Solar DC Inverters',
            'solarRooftopPV' => 'Solar Rooftop PV',
            'woodWorkingPlant' => 'Wood Working Plant',
        ];
    }
}
