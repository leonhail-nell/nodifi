<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self allTerrainVehicle()
 * @method static self cropsgHay()
 * @method static self fencing()
 * @method static self fertilisergSlurry()
 * r @method static self gPSgLaserLevelling()
 * @method static self handlinggStorage()
 * @method static self harvestergHeader()
 * @method static self irrigation()
 * @method static self livestock()
 * @method static self other()
 * @method static self seedinggPlanting()
 * @method static self sprayer()
 * @method static self storage()
 * @method static self tillageEquipment()
 * @method static self tractorTracked()
 * @method static self tractorWheeled()
 * @method static self tractorFrontAttachment()
 *
 * @method static self isAllTerrainVehicle(int|string $value = null)
 * @method static self isCropsgHay(int|string $value = null)
 * @method static self isFencing(int|string $value = null)
 * @method static self isFertilisergSlurry(int|string $value = null)
 * r @method static self isGPSgLaserLevelling(int|string $value = null)
 * @method static self isHandlinggStorage(int|string $value = null)
 * @method static self isHarvestergHeader(int|string $value = null)
 * @method static self isIrrigation(int|string $value = null)
 * @method static self isLivestock(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isSeedinggPlanting(int|string $value = null)
 * @method static self isSprayer(int|string $value = null)
 * @method static self isStorage(int|string $value = null)
 * @method static self isTillageEquipment(int|string $value = null)
 * @method static self isTractorTracked(int|string $value = null)
 * @method static self isTractorWheeled(int|string $value = null)
 * @method static self isTractorFrontAttachment(int|string $value = null)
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
            'gPSLaserLevelling' => 'GPS / Laser / Levelling',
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
