<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self ANZ()
 * @method static self NAB()
 * @method static self westpac()
 * @method static self latitudeGE()
 * @method static self other()
 * @method static bool isaNZ(int|string $value = null)
 * @method static bool isnAB(int|string $value = null)
 * @method static bool isWestpac(int|string $value = null)
 * @method static bool isLatitudeGE(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Provider extends Lookup
{
    public static function fromNodifi($enum = null): Provider
    {
        return parent::fromNodifi($enum) ?? Provider::other();
    }
}
