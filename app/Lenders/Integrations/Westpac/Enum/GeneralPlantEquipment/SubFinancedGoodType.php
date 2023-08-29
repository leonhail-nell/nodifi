<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\GeneralPlantEquipment;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;

enum SubFinancedGoodType: string implements HasLabel, Nodifiable, SubFinancedGoodTypeContract
{
    use Labellable;
    use MapsToLender;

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

    public static function map(): array
    {
        return [
            Purchase::industrialPlantLathesEtc()->value => self::OtherPlantEquipmentAndIndustrial->value,
            Purchase::solarEquipment()->value => self::SolarRooftopPV->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::HeatingAndCooling => 'Heating and Cooling',
            self::ArboristAndLandscapingEquipment => 'Arborist and Landscaping Equipment',
            self::ButchersPlant => 'Butchers Plant',
            self::ManufacturingAndMachining => 'Manufacturing and Machining',
            self::Cleaning => 'Cleaning',
            self::Compressors => 'Compressors',
            self::EngineeringMachine => 'Engineering Machine',
            self::EnginePlantEquipmentAndIndustrial => 'Engine',
            self::Generator => 'Generator',
            self::HotWaterPlant => 'Hot Water Plant',
            self::LightingPlant => 'Lighting Plant',
            self::PhotoProcessPlant => 'Photo Process Plant',
            self::PrintingPress => 'Printing Press',
            self::Pump => 'Pump',
            self::Fitout => 'Fitout',
            self::SewingMachine => 'Sewing Machine',
            self::WoodWorkingPlant => 'Wood Working Plant',
            self::PowerMeteringEquipment => 'Power Metering Equipment',
            self::SolarRooftopPV => 'Solar Rooftop PV',
            self::SolarDCInverters => 'Solar DC Inverters',
            self::OtherEnergyEfficientEquipment => 'Other Energy Efficient Equipment',
            self::OtherPlantEquipmentAndIndustrial => 'Other',
            default => $this->value
        };
    }
}
