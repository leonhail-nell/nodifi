<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self allTerrainVehicle()
 * @method static self cropsHay()
 * @method static self fencing()
 * @method static self fertiliserSlurry()
 * @method static self GPSLaserLevelling()
 * @method static self handlingStorage()
 * @method static self harvesterHeader()
 * @method static self irrigation()
 * @method static self livestock()
 * @method static self other()
 * @method static self seedingPlanting()
 * @method static self sprayer()
 * @method static self storage()
 * @method static self tillageEquipment()
 * @method static self tractorTracked()
 * @method static self tractorWheeled()
 * @method static self tractorFrontAttachments()
 * @method static bool isAllTerrainVehicle(int|string $value = null)
 * @method static bool isCropsHay(int|string $value = null)
 * @method static bool isFencing(int|string $value = null)
 * @method static bool isFertiliserSlurry(int|string $value = null)
 * @method static bool isGPSLaserLevelling(int|string $value = null)
 * @method static bool isHandlingStorage(int|string $value = null)
 * @method static bool isHarvesterHeader(int|string $value = null)
 * @method static bool isIrrigation(int|string $value = null)
 * @method static bool isLivestock(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSeedingPlanting(int|string $value = null)
 * @method static bool isSprayer(int|string $value = null)
 * @method static bool isStorage(int|string $value = null)
 * @method static bool isTillageEquipment(int|string $value = null)
 * @method static bool isTractorTracked(int|string $value = null)
 * @method static bool isTractorWheeled(int|string $value = null)
 * @method static bool isTractorFrontAttachments(int|string $value = null)
 */
class AgriculturalAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'allTerrainVehicle' => 'All Terrain Vehicle',
            'cropsHay' => 'Crops / Hay',
            'fencing' => 'Fencing',
            'fertiliserSlurry' => 'Fertiliser / Slurry',
            'GPSLaserLevelling' => 'GPS / Laser / Levelling',
            'handlingStorage' => 'Handling / Storage',
            'harvesterHeader' => 'Harvester / Header',
            'irrigation' => 'Irrigation',
            'livestock' => 'Livestock',
            'other' => 'Other',
            'seedingPlanting' => 'Seeding / Planting',
            'sprayer' => 'Sprayer',
            'storage' => 'Storage',
            'tillageEquipment' => 'Tillage Equipment',
            'tractorTracked' => 'Tractor - Tracked',
            'tractorWheeled' => 'Tractor - Wheeled',
            'tractorFrontAttachments' => 'Tractor Front Attachments',
        ];
    }
}
