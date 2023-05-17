<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\GeneralPlantEquipment;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case HeatingAndCooling = 'HeatingAndCooling';

    case ArboristAndLandscapingEquipment = 'ArboristAndLandscapingEquipment';

    case ButchersPlant = 'ButchersPlant';

    case ManufacturingAndMachining = 'ManufacturingAndMachining';

    case Cleaning = 'Cleaning';

    case Compressors = 'Compressors';

    case EngineeringMachine = 'EngineeringMachine';

    case EnginePlantEquipmentAndIndustrial = 'EnginePlantEquipmentAndIndustrial';

    case Generator = 'Generator';

    case HotWaterPlant = 'HotWaterPlant';

    case LightingPlant = 'LightingPlant';

    case PhotoProcessPlant = 'PhotoProcessPlant';

    case PrintingPress = 'PrintingPress';

    case Pump = 'Pump';

    case Fitout = 'Fitout';

    case SewingMachine = 'SewingMachine';

    case WoodWorkingPlant = 'WoodWorkingPlant';

    case PowerMeteringEquipment = 'PowerMeteringEquipment';

    case SolarRooftopPV = 'SolarRooftopPV';

    case SolarDCInverters = 'SolarDCInverters';

    case OtherEnergyEfficientEquipment = 'OtherEnergyEfficientEquipment';

    case OtherPlantEquipmentAndIndustrial = 'OtherPlantEquipmentAndIndustrial';

    public function label(): string
    {
        return match ($this) {
            static::HeatingAndCooling => 'Heating and Cooling',
            static::ArboristAndLandscapingEquipment => 'Arborist and Landscaping Equipment',
            static::ButchersPlant => 'Butchers Plant',
            static::ManufacturingAndMachining => 'Manufacturing and Machining',
            static::Cleaning => 'Cleaning',
            static::Compressors => 'Compressors',
            static::EngineeringMachine => 'Engineering Machine',
            static::EnginePlantEquipmentAndIndustrial => 'Engine',
            static::Generator => 'Generator',
            static::HotWaterPlant => 'Hot Water Plant',
            static::LightingPlant => 'Lighting Plant',
            static::PhotoProcessPlant => 'Photo Process Plant',
            static::PrintingPress => 'Printing Press',
            static::Pump => 'Pump',
            static::Fitout => 'Fitout',
            static::SewingMachine => 'Sewing Machine',
            static::WoodWorkingPlant => 'Wood Working Plant',
            static::PowerMeteringEquipment => 'Power Metering Equipment',
            static::SolarRooftopPV => 'Solar Rooftop PV',
            static::SolarDCInverters => 'Solar DC Inverters',
            static::OtherEnergyEfficientEquipment => 'Other Energy Efficient Equipment',
            static::OtherPlantEquipmentAndIndustrial => 'Other',
            default => $this->value
        };
    }
}
