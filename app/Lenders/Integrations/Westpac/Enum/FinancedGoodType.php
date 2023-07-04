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
            self::Agricultural => 'Agricultural',
            self::Aircraft => 'Aircraft',
            self::Cleaning => 'Cleaning',
            self::EarthMovingMiningAndConstruction => 'Earth Moving, Mining and Construction',
            self::FinancialAsset => 'Financial Asset',
            self::HospitalityAndLeisure => 'Hospitality and Leisure',
            self::ITAndAVEquipment => 'IT and AV equipment',
            self::MaterialsHandlingAndLifting => 'Materials Handling and Lifting',
            self::Medical => 'Medical',
            self::MobileComputing => 'Mobile Computing',
            self::MotorVehicleAndTransport => 'Motor Vehicle and Transport',
            self::OfficeEquipment => 'Office Equipment',
            self::PlantEquipmentAndIndustrial => 'Plant, Equipment and Industrial',
            self::ToolsOfTrade => 'Tools of Trade',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
