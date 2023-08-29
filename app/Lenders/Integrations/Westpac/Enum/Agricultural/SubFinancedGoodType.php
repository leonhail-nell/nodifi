<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Agricultural;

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

    case AllTerrainVehicle = 'AllTerrainVehicle';

    case CropsHay = 'CropsHay';

    case Fencing = 'Fencing';

    case FertiliserSlurry = 'FertiliserSlurry';

    case GPSLaserLevelling = 'GPSLaserLevelling';

    case HandlingStorage = 'HandlingStorage';

    case HarvesterHeader = 'HarvesterHeader';

    case Irrigation = 'Irrigation';

    case Livestock = 'Livestock';

    case SeedingPlanting = 'SeedingPlanting';

    case Sprayer = 'Sprayer';

    case StorageAgricultural = 'StorageAgricultural';

    case TillageEquipment = 'TillageEquipment';

    case TractorWheeled = 'TractorWheeled';

    case TractorFrontAttachments = 'TractorFrontAttachments';

    case OtherAgricultural = 'OtherAgricultural';

    public static function map(): array
    {
        return [
            Purchase::agriculturalMachinery()->value => self::OtherAgricultural->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::AllTerrainVehicle => 'All Terrain Vehicle',
            self::CropsHay => 'Crops / Hay',
            self::Fencing => 'Fencing',
            self::FertiliserSlurry => 'Fertiliser / Slurry',
            self::GPSLaserLevelling => 'GPS / Laser / Levelling',
            self::HandlingStorage => 'Handling / Storage',
            self::HarvesterHeader => 'Harvester / Header',
            self::Irrigation => 'Irrigation',
            self::Livestock => 'Livestock',
            self::SeedingPlanting => 'Seeding / Planting',
            self::Sprayer => 'Sprayer',
            self::StorageAgricultural => 'Storage',
            self::TillageEquipment => 'Tillage Equipment',
            self::TractorWheeled => 'Tractor - Wheeled',
            self::TractorFrontAttachments => 'Tractor Front Attachments',
            self::OtherAgricultural => 'Other',
            default => $this->value
        };
    }
}
