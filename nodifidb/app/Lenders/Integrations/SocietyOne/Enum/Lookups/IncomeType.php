<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self casual()
 * @method static self fullTime()
 * @method static self other()
 * @method static self partTime()
 * @method static self seasonal()
 * @method static self selfEmployed()
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isSeasonal(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 */
class IncomeType extends Lookup
{
    public static function fromNodifi($enum = null): IncomeType
    {
        return parent::fromNodifi($enum) ?? IncomeType::other();
    }
}
