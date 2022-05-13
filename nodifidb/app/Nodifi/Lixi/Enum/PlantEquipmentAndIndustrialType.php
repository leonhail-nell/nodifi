<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self arboristandLandscapingEquipment()
 * @method static self butchersPlant()
 * @method static self cleaning()
 * @method static self compressors()
 * @method static self engine()
 * @method static self engineeringMachine()
 * @method static self fitout()
 * @method static self generator()
 * @method static self heatingandCooling()
 * @method static self hotWaterPlant()
 * @method static self lightingPlant()
 * @method static self manufacturingandMachining()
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
 * @method static self isArboristandLandscapingEquipment(int|string $value = null)
 * @method static self isButchersPlant(int|string $value = null)
 * @method static self isCleaning(int|string $value = null)
 * @method static self isCompressors(int|string $value = null)
 * @method static self isEngine(int|string $value = null)
 * @method static self isEngineeringMachine(int|string $value = null)
 * @method static self isFitout(int|string $value = null)
 * @method static self isGenerator(int|string $value = null)
 * @method static self isHeatingandCooling(int|string $value = null)
 * @method static self isHotWaterPlant(int|string $value = null)
 * @method static self isLightingPlant(int|string $value = null)
 * @method static self isManufacturingandMachining(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPhotoProcessPlant(int|string $value = null)
 * @method static self isPowerMeteringEquipment(int|string $value = null)
 * @method static self isPrintingPress(int|string $value = null)
 * @method static self isPump(int|string $value = null)
 * @method static self isSewingMachine(int|string $value = null)
 * @method static self isSolarDCInverters(int|string $value = null)
 * @method static self isSolarRooftopPV(int|string $value = null)
 * @method static self isWoodWorkingPlant(int|string $value = null)
 */
class PlantEquipmentAndIndustrialType extends Enum
{
    protected static function values(): array
    {
        return [
            'arboristandLandscapingEquipment' => 'Arborist and Landscaping Equipment',
            'butchersPlant' => 'Butchers Plant',
            'cleaning' => 'Cleaning',
            'compressors' => 'Compressors',
            'engine' => 'Engine',
            'engineeringMachine' => 'Engineering Machine',
            'fitout' => 'Fitout',
            'generator' => 'Generator',
            'heatingandCooling' => 'Heating and Cooling',
            'hotWaterPlant' => 'Hot Water Plant',
            'lightingPlant' => 'Lighting Plant',
            'manufacturingandMachining' => 'Manufacturing and Machining',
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
