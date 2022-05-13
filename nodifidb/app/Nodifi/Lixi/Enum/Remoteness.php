<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self innerRegional()
 * @method static self majorCities()
 * @method static self outerRegional()
 * @method static self remote()
 * @method static self veryRemote()
 *
 * @method static self isInnerRegional(int|string $value = null)
 * @method static self isMajorCities(int|string $value = null)
 * @method static self isOuterRegional(int|string $value = null)
 * @method static self isRemote(int|string $value = null)
 * @method static self isVeryRemote(int|string $value = null)
 */
class Remoteness extends Enum
{
    protected static function values(): array
    {
        return [
            'innerRegional' => 'Inner Regional',
            'majorCities' => 'Major Cities',
            'outerRegional' => 'Outer Regional',
            'remote' => 'Remote',
            'veryRemote' => 'Very Remote',
        ];
    }
}
