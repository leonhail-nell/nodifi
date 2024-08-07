<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self dr()
 * @method static self hon()
 * @method static self lady()
 * @method static self miss()
 * @method static self mr()
 * @method static self mrs()
 * @method static self ms()
 * @method static self mx()
 * @method static self other()
 * @method static self prof()
 * @method static self RHon()
 * @method static self rev()
 * @method static self sir()
 * @method static bool isDr(int|string $value = null)
 * @method static bool isHon(int|string $value = null)
 * @method static bool isLady(int|string $value = null)
 * @method static bool isMiss(int|string $value = null)
 * @method static bool isMr(int|string $value = null)
 * @method static bool isMrs(int|string $value = null)
 * @method static bool isMs(int|string $value = null)
 * @method static bool isMx(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isProf(int|string $value = null)
 * @method static bool isRHon(int|string $value = null)
 * @method static bool isRev(int|string $value = null)
 * @method static bool isSir(int|string $value = null)
 */
class NameTitle extends Enum
{
    protected static function values(): array
    {
        return [
            'dr' => 'Dr',
            'hon' => 'Hon',
            'lady' => 'Lady',
            'miss' => 'Miss',
            'mr' => 'Mr',
            'mrs' => 'Mrs',
            'ms' => 'Ms',
            'mx' => 'Mx',
            'other' => 'Other',
            'prof' => 'Prof',
            'RHon' => 'R Hon',
            'rev' => 'Rev',
            'sir' => 'Sir',
        ];
    }
}
