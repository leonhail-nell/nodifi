<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self australianCapitalTerritory()
 * @method static self newSouthWales()
 * @method static self northernTerritory()
 * @method static self queensland()
 * @method static self southAustralia()
 * @method static self tasmania()
 * @method static self victoria()
 * @method static self westernAustralia()
 * @method static self outsideAustralia()
 * @method static self isAustralianCapitalTerritory(int|string $value = null)
 * @method static self isNewSouthWales(int|string $value = null)
 * @method static self isNorthernTerritory(int|string $value = null)
 * @method static self isQueensland(int|string $value = null)
 * @method static self isSouthAustralia(int|string $value = null)
 * @method static self isTasmania(int|string $value = null)
 * @method static self isVictoria(int|string $value = null)
 * @method static self isWesternAustralia(int|string $value = null)
 * @method static self isOutsideAustralia(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class State extends Value
{
    use MakeWhenFilled;

    /**
     * @throws \InvalidArgumentException
     */
    public static function fromAbbreviation(?string $state): ?self
    {
        if (blank($state)) {
            return null;
        }

        switch ($state) {
            case 'ACT':
                return self::australianCapitalTerritory();

            case 'NSW':
                return self::newSouthWales();

            case 'NT':
                return self::northernTerritory();

            case 'QLD':
                return self::queensland();

            case 'SA':
                return self::southAustralia();

            case 'TAS':
                return self::tasmania();

            case 'VIC':
                return self::victoria();

            case 'WA':
                return self::westernAustralia();
        }

        throw new InvalidArgumentException("Invalid state `{$state}`.");
    }

    public static function checkOutsideAustralia(State|string|null $state): bool
    {
        if (is_null($state)) {
            return false;
        }

        return static::from($state)->equals(static::outsideAustralia()) === true;
    }
}
