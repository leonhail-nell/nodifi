<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fixturesAndFittings()
 * @method static self other()
 * @method static self photocopierPrinter()
 * @method static self telephoneSystems()
 *
 * @method static bool isFixturesAndFittings(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPhotocopierPrinter(int|string $value = null)
 * @method static bool isTelephoneSystems(int|string $value = null)
 */
class OfficeEquipmentType extends Enum
{
    protected static function values(): array
    {
        return [
            'fixturesAndFittings' => 'Fixtures and Fittings',
            'other' => 'Other',
            'photocopierPrinter' => 'Photocopier/Printer',
            'telephoneSystems' => 'Telephone Systems',
        ];
    }
}
