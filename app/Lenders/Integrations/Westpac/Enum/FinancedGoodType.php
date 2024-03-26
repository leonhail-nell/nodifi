<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;

enum FinancedGoodType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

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

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->value => self::MotorVehicleAndTransport->value,
            Purchase::boatMoared()->value => self::MotorVehicleAndTransport->value,
            Purchase::boatTrailered()->value => self::MotorVehicleAndTransport->value,
            Purchase::camperTrailer()->value => self::MotorVehicleAndTransport->value,
            Purchase::caravan()->value => self::MotorVehicleAndTransport->value,
            Purchase::horseFloat()->value => self::MotorVehicleAndTransport->value,
            Purchase::jetski()->value => self::MotorVehicleAndTransport->value,
            Purchase::marineEngine()->value => self::MotorVehicleAndTransport->value,
            Purchase::motorbikeRoadRegistered()->value => self::MotorVehicleAndTransport->value,
            Purchase::motorhome()->value => self::MotorVehicleAndTransport->value,
            Purchase::trailBikeUnregistered()->value => self::MotorVehicleAndTransport->value,
            Purchase::bus()->value => self::MotorVehicleAndTransport->value,
            Purchase::crane()->value => self::MaterialsHandlingAndLifting->value,
            Purchase::primeMover()->value => self::EarthMovingMiningAndConstruction->value,
            Purchase::rigidTruck45t()->value => self::MotorVehicleAndTransport->value,
            Purchase::trailerTruck()->value => self::MotorVehicleAndTransport->value,
            Purchase::agriculturalMachinery()->value => self::Agricultural->value,
            Purchase::yellowGoods()->value => self::EarthMovingMiningAndConstruction->value,
            Purchase::computerHardware()->value => self::ITAndAVEquipment->value,
            Purchase::industrialPlantLathesEtc()->value => self::PlantEquipmentAndIndustrial->value,
            Purchase::materialHandlingForkLiftsEtc()->value => self::MaterialsHandlingAndLifting->value,
            Purchase::medicalEquipment()->value => self::Medical->value,
            Purchase::officeEquipmentCopiersEtc()->value => self::OfficeEquipment->value,
            Purchase::POSSystems()->value => self::ITAndAVEquipment->value,
            Purchase::solarEquipment()->value => self::PlantEquipmentAndIndustrial->value,
            Purchase::otherNotListed()->value => self::Other->value,
            Purchase::lightTrailer()->value => self::MotorVehicleAndTransport->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
