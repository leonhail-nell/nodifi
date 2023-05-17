<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Agricultural;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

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

    public function label(): string
    {
        return match ($this) {
            static::AllTerrainVehicle => 'All Terrain Vehicle',
            static::CropsHay => 'Crops / Hay',
            static::Fencing => 'Fencing',
            static::FertiliserSlurry => 'Fertiliser / Slurry',
            static::GPSLaserLevelling => 'GPS / Laser / Levelling',
            static::HandlingStorage => 'Handling / Storage',
            static::HarvesterHeader => 'Harvester / Header',
            static::Irrigation => 'Irrigation',
            static::Livestock => 'Livestock',
            static::SeedingPlanting => 'Seeding / Planting',
            static::Sprayer => 'Sprayer',
            static::StorageAgricultural => 'Storage',
            static::TillageEquipment => 'Tillage Equipment',
            static::TractorWheeled => 'Tractor - Wheeled',
            static::TractorFrontAttachments => 'Tractor Front Attachments',
            static::OtherAgricultural => 'Other',
            default => $this->value
        };
    }
}
