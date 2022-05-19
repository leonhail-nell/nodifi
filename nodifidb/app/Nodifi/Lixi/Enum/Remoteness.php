<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self innerRegional()
 * @method static self majorCities()
 * @method static self outerRegional()
 * @method static self remote()
 * @method static self veryRemote()
 *
 * @method static bool isInnerRegional(int|string $value = null)
 * @method static bool isMajorCities(int|string $value = null)
 * @method static bool isOuterRegional(int|string $value = null)
 * @method static bool isRemote(int|string $value = null)
 * @method static bool isVeryRemote(int|string $value = null)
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
