<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\EarthMovingFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case ConcreteEquipment = 'ConcreteEquipment';

    case Conveyor = 'Conveyor';

    case CrushingScreening = 'CrushingScreening';

    case Dozer = 'Dozer';

    case DrillRig = 'DrillRig';

    case ExcavatorFaceShovel = 'ExcavatorFaceShovel';

    case Grader = 'Grader';

    case Loader = 'Loader';

    case RollerCompacting = 'RollerCompacting';

    case Scraper = 'Scraper';

    case OffHighwayTruck = 'OffHighwayTruck';

    case Forestry = 'Forestry';

    case RoadMaintenance = 'RoadMaintenance';

    case Trenching = 'Trenching';

    case SweepingCleaning = 'SweepingCleaning';

    case OtherEarthMovingMiningAndConstruction = 'OtherEarthMovingMiningAndConstruction';

    public function label(): string
    {
        return match ($this) {
            self::ConcreteEquipment => 'Concrete Equipment',
            self::Conveyor => 'Conveyor',
            self::CrushingScreening => 'Crushing / Screening',
            self::Dozer => 'Dozer',
            self::DrillRig => 'Drill Rig',
            self::ExcavatorFaceShovel => 'Excavator / Face Shovel',
            self::Grader => 'Grader',
            self::Loader => 'Loader',
            self::RollerCompacting => 'Roller / Compacting',
            self::Scraper => 'Scraper',
            self::OffHighwayTruck => 'Off Highway Truck',
            self::Forestry => 'Forestry',
            self::RoadMaintenance => 'Road Maintenance',
            self::Trenching => 'Trenching',
            self::SweepingCleaning => 'Sweeping / Cleaning',
            self::OtherEarthMovingMiningAndConstruction => 'Other',
            default => $this->value
        };
    }
}
