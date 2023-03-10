<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self weekly()
 * @method static self yearly()
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isYearly(int|string $value = null)
 */
class Frequency extends Lookup
{
    public static function fromNodifi($enum = null): static
    {
        return parent::fromNodifi($enum) ?? static::monthly();
    }
}
