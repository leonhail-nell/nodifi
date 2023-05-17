<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum FinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Agricultural = 'Agricultural';

    case Aircraft = 'Aircraft';

    case Cleaning = 'Cleaning';

    case EarthMovingMiningAndConstruction = 'EarthMovingMiningAndConstruction';

    case FinancialAsset = 'FinancialAsset';

    case HospitalityAndLeisure = 'HospitalityAndLeisure';

    case ITAndAVEquipment = 'ITAndAVEquipment';

    case MaterialsHandlingAndLifting = 'MaterialsHandlingAndLifting';

    case Medical = 'Medical';

    case MobileComputing = 'MobileComputing';

    case MotorVehicleAndTransport = 'MotorVehicleAndTransport';

    case OfficeEquipment = 'OfficeEquipment';

    case PlantEquipmentAndIndustrial = 'PlantEquipmentAndIndustrial';

    case ToolsOfTrade = 'ToolsOfTrade';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            static::Agricultural => 'Agricultural',
            static::Aircraft => 'Aircraft',
            static::Cleaning => 'Cleaning',
            static::EarthMovingMiningAndConstruction => 'Earth Moving, Mining and Construction',
            static::FinancialAsset => 'Financial Asset',
            static::HospitalityAndLeisure => 'Hospitality and Leisure',
            static::ITAndAVEquipment => 'IT and AV equipment',
            static::MaterialsHandlingAndLifting => 'Materials Handling and Lifting',
            static::Medical => 'Medical',
            static::MobileComputing => 'Mobile Computing',
            static::MotorVehicleAndTransport => 'Motor Vehicle and Transport',
            static::OfficeEquipment => 'Office Equipment',
            static::PlantEquipmentAndIndustrial => 'Plant, Equipment and Industrial',
            static::ToolsOfTrade => 'Tools of Trade',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
