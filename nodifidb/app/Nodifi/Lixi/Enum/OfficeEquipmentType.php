<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self fixturesandFittings()
 * @method static self other()
 * @method static self photocopierPrinter()
 * @method static self telephoneSystems()
 *
 * @method static self isFixturesandFittings(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPhotocopierPrinter(int|string $value = null)
 * @method static self isTelephoneSystems(int|string $value = null)
 */
class OfficeEquipmentType extends Enum
{
    protected static function values(): array
    {
        return [
            'fixturesandFittings' => 'Fixtures and Fittings',
            'other' => 'Other',
            'photocopierPrinter' => 'PhotocopierPrinter',
            'telephoneSystems' => 'Telephone Systems',
        ];
    }
}
