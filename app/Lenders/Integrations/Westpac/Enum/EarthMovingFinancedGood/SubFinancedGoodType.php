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
            static::ConcreteEquipment => 'Concrete Equipment',
            static::Conveyor => 'Conveyor',
            static::CrushingScreening => 'Crushing / Screening',
            static::Dozer => 'Dozer',
            static::DrillRig => 'Drill Rig',
            static::ExcavatorFaceShovel => 'Excavator / Face Shovel',
            static::Grader => 'Grader',
            static::Loader => 'Loader',
            static::RollerCompacting => 'Roller / Compacting',
            static::Scraper => 'Scraper',
            static::OffHighwayTruck => 'Off Highway Truck',
            static::Forestry => 'Forestry',
            static::RoadMaintenance => 'Road Maintenance',
            static::Trenching => 'Trenching',
            static::SweepingCleaning => 'Sweeping / Cleaning',
            static::OtherEarthMovingMiningAndConstruction => 'Other',
            default => $this->value
        };
    }
}
