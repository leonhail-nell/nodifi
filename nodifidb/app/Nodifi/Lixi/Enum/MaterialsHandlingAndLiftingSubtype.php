<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self dieselForklift()
 * @method static self electricForklift()
 * @method static self loaderCrane()
 * @method static self mobileCrane()
 * @method static self overheadCrane()
 * @method static self roughTerrainCrane()
 * @method static self telescopicCrane()
 * @method static self towerCrane()
 *
 * @method static bool isDieselForklift(int|string $value = null)
 * @method static bool isElectricForklift(int|string $value = null)
 * @method static bool isLoaderCrane(int|string $value = null)
 * @method static bool isMobileCrane(int|string $value = null)
 * @method static bool isOverheadCrane(int|string $value = null)
 * @method static bool isRoughTerrainCrane(int|string $value = null)
 * @method static bool isTelescopicCrane(int|string $value = null)
 * @method static bool isTowerCrane(int|string $value = null)
 */
class MaterialsHandlingAndLiftingSubtype extends Enum
{
    protected static function values(): array
    {
        return [
            'dieselForklift' => 'Diesel Forklift',
            'electricForklift' => 'Electric Forklift',
            'loaderCrane' => 'Loader Crane',
            'mobileCrane' => 'Mobile Crane',
            'overheadCrane' => 'Overhead Crane',
            'roughTerrainCrane' => 'Rough Terrain Crane',
            'telescopicCrane' => 'Telescopic Crane',
            'towerCrane' => 'Tower Crane',
        ];
    }
}
