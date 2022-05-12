<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self crusher()
 * @method static self directionalDrill()
 * @method static self drillandBlastRig()
 * @method static self screen()
 * @method static self skidSteerLoader()
 * @method static self trackedLoader()
 * @method static self wheeledLoader()
 *
 * @method static self isCrusher(int|string $value = null)
 * @method static self isDirectionalDrill(int|string $value = null)
 * @method static self isDrillandBlastRig(int|string $value = null)
 * @method static self isScreen(int|string $value = null)
 * @method static self isSkidSteerLoader(int|string $value = null)
 * @method static self isTrackedLoader(int|string $value = null)
 * @method static self isWheeledLoader(int|string $value = null)
 */
class EarthMovingMiningAndConstructionSubType extends Enum
{
    protected static function values(): array
    {
        return [
            'crusher' => 'Crusher',
            'directionalDrill' => 'Directional Drill',
            'drillandBlastRig' => 'Drill and Blast Rig',
            'screen' => 'Screen',
            'skidSteerLoader' => 'Skid-Steer Loader',
            'trackedLoader' => 'Tracked Loader',
            'wheeledLoader' => 'Wheeled Loader',
        ];
    }
}
