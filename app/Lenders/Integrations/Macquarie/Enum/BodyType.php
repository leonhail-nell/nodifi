<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self fourWd()
 * @method static self bus()
 * @method static self cabriolet()
 * @method static self caravan()
 * @method static self coupe()
 * @method static self forklift()
 * @method static self hatch()
 * @method static self lorry()
 * @method static self mobilePlant()
 * @method static self motorcycle()
 * @method static self panelvan()
 * @method static self primeMover()
 * @method static self sedan()
 * @method static self smallBus()
 * @method static self stationWagon()
 * @method static self tractor()
 * @method static self trailer()
 * @method static self utility()
 * @method static bool is4Wd(int|string $value = null)
 * @method static bool isBus(int|string $value = null)
 * @method static bool isCabriolet(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isCoupe(int|string $value = null)
 * @method static bool isForklift(int|string $value = null)
 * @method static bool isHatch(int|string $value = null)
 * @method static bool isLorry(int|string $value = null)
 * @method static bool isMobilePlant(int|string $value = null)
 * @method static bool isMotorcycle(int|string $value = null)
 * @method static bool isPanelvan(int|string $value = null)
 * @method static bool isPrimeMover(int|string $value = null)
 * @method static bool isSedan(int|string $value = null)
 * @method static bool isSmallBus(int|string $value = null)
 * @method static bool isStationWagon(int|string $value = null)
 * @method static bool isTractor(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isUtility(int|string $value = null)
 */
class BodyType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    protected static function values(): array
    {
        return [
            'fourWd' => '4WD',
            'bus' => 'BUS',
            'cabriolet' => 'CABRIOLET',
            'caravan' => 'CARAVAN',
            'coupe' => 'COUPE',
            'forklift' => 'FORKLIFT',
            'hatch' => 'HATCH',
            'lorry' => 'LORRY',
            'mobilePlant' => 'MOBILEPLANT',
            'motorcycle' => 'MOTORCYCLE',
            'panelvan' => 'PANELVAN',
            'primeMover' => 'PRIMEMOVER',
            'sedan' => 'SEDAN',
            'smallBus' => 'SMALLBUS',
            'stationWagon' => 'STATIONWAGON',
            'tractor' => 'TRACTOR',
            'trailer' => 'TRAILER',
            'utility' => 'UTILITY',
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
