<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self casual()
 * @method static self contract()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self selfEmployed()
 * @method static self unemployed()
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isUnemployed(int|string $value = null)
 */
class EmploymentType extends Lookup
{
    //
}
