<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self boarding()
 * @method static self livingWithParents()
 * @method static self ownHomeOutright()
 * @method static self ownHomeWithMortgage()
 * @method static self renting()
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isOwnHomeOutright(int|string $value = null)
 * @method static bool isOwnHomeWithMortgage(int|string $value = null)
 * @method static bool isRenting(int|string $value = null)
 */
class ResidenceType extends Lookup
{
    //
}
