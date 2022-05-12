<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isDieselForklift(int|string $value = null)
 * @method static self isElectricForklift(int|string $value = null)
 * @method static self isLoaderCrane(int|string $value = null)
 * @method static self isMobileCrane(int|string $value = null)
 * @method static self isOverheadCrane(int|string $value = null)
 * @method static self isRoughTerrainCrane(int|string $value = null)
 * @method static self isTelescopicCrane(int|string $value = null)
 * @method static self isTowerCrane(int|string $value = null)
 */
class MaterialsHandlingAndLiftingSubType extends Enum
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
