<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self boarder()
 * @method static self livingWithParents()
 * @method static self ownAHomeWithMortgage()
 * @method static self ownAHomeWithoutMortgage()
 * @method static self tenantWithoutMortgage()
 * @method static bool isBoarder(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isOwnAHomeWithMortgage(int|string $value = null)
 * @method static bool isOwnAHomeWithoutMortgage(int|string $value = null)
 * @method static bool isTenantWithoutMortgage(int|string $value = null)
 */
class OwnershipStatus extends Lookup
{
    //
}
