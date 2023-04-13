<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self benefits()
 * @method static self other()
 * @method static self pension()
 * @method static self rent()
 * @method static bool isBenefits(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPension(int|string $value = null)
 * @method static bool isRent(int|string $value = null)
 */
class IncomeType extends Lookup
{
    public static function fromNodifi($enum = null): IncomeType
    {
        return parent::fromNodifi($enum) ?? IncomeType::other();
    }
}
