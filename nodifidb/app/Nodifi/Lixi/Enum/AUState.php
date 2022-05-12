<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self act()
 * @method static self nsw()
 * @method static self nt()
 * @method static self qld()
 * @method static self sa()
 * @method static self tas()
 * @method static self vic()
 * @method static self wa()
 *
 * @method static self isAct(int|string $value = null)
 * @method static self isNsw(int|string $value = null)
 * @method static self isNt(int|string $value = null)
 * @method static self isQld(int|string $value = null)
 * @method static self isSa(int|string $value = null)
 * @method static self isTas(int|string $value = null)
 * @method static self isVic(int|string $value = null)
 * @method static self isWa(int|string $value = null)
 */
class AUState extends Enum
{
    protected static function values(): array
    {
        return [
            'act' => 'ACT',
            'nsw' => 'NSW',
            'nt' => 'NT',
            'qld' => 'QLD',
            'sa' => 'SA',
            'tas' => 'TAS',
            'vic' => 'VIC',
            'wa' => 'WA',
        ];
    }
}
