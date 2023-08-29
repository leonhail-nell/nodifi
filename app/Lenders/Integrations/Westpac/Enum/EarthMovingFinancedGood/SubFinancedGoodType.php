<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\EarthMovingFinancedGood;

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

    public static function map(): array
    {
        return [
            Purchase::primeMover()->value => self::OtherEarthMovingMiningAndConstruction->value,
            Purchase::rigidTruck45t()->value => self::OffHighwayTruck->value,
            Purchase::yellowGoods()->value => self::OtherEarthMovingMiningAndConstruction->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
