<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self crusher()
 * @method static self directionalDrill()
 * @method static self drillAndBlastRig()
 * @method static self screen()
 * @method static self skidSteerLoader()
 * @method static self trackedLoader()
 * @method static self wheeledLoader()
 *
 * @method static bool isCrusher(int|string $value = null)
 * @method static bool isDirectionalDrill(int|string $value = null)
 * @method static bool isDrillAndBlastRig(int|string $value = null)
 * @method static bool isScreen(int|string $value = null)
 * @method static bool isSkidSteerLoader(int|string $value = null)
 * @method static bool isTrackedLoader(int|string $value = null)
 * @method static bool isWheeledLoader(int|string $value = null)
 */
class EarthMovingMiningAndConstructionSubtype extends Enum
{
    protected static function values(): array
    {
        return [
            'crusher' => 'Crusher',
            'directionalDrill' => 'Directional Drill',
            'drillAndBlastRig' => 'Drill and Blast Rig',
            'screen' => 'Screen',
            'skidSteerLoader' => 'Skid-Steer Loader',
            'trackedLoader' => 'Tracked Loader',
            'wheeledLoader' => 'Wheeled Loader',
        ];
    }
}
