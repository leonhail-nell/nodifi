<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum;

use App\Models\Application\Person;
use Spatie\Enum\Enum;

/**
 * @method static self zero()
 * @method static self one()
 * @method static self two()
 * @method static self threeOrMore()
 * @method static bool isZero(int|string $value = null)
 * @method static bool isOne(int|string $value = null)
 * @method static bool isTwo(int|string $value = null)
 * @method static bool isThreeOrMore(int|string $value = null)
 */
class NumberOfDependants extends Enum
{
    protected static function values(): array
    {
        return [
            'zero' => '0',
            'one' => '1',
            'two' => '2',
            'threeOrMore' => '3 or more',
        ];
    }

    public static function fromPerson(Person $person): NumberOfDependants
    {
        $dependants = $person->number_of_dependants ?: 0;

        return [
            0 => static::zero(),
            1 => static::one(),
            2 => static::two(),
        ][$dependants] ?? static::threeOrMore();
    }
}
