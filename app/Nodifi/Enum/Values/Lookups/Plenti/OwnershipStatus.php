<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self boarder()
 * @method static self livingWithParents()
 * @method static self ownAHomeWithMortgage()
 * @method static self ownAHomeWithoutMortgage()
 * @method static self tenantWithMortgage()
 * @method static self tenantWithoutMortgage()
 * @method static bool isBoarder(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isOwnAHomeWithMortgage(int|string $value = null)
 * @method static bool isOwnAHomeWithoutMortgage(int|string $value = null)
 * @method static bool isTenantWithMortgage(int|string $value = null)
 * @method static bool isTenantWithoutMortgage(int|string $value = null)
 */
class OwnershipStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            ResidentialSituation::mortgageOwnerOccupied()->value => static::ownAHomeWithMortgage()->value,
            ResidentialSituation::ownOutright()->value => static::ownAHomeWithoutMortgage()->value,
            ResidentialSituation::employerProvided()->value => static::tenantWithoutMortgage()->value,
            ResidentialSituation::renterAgent()->value => static::tenantWithoutMortgage()->value,
            ResidentialSituation::renterPrivate()->value => static::tenantWithoutMortgage()->value,
            ResidentialSituation::livingWithParents()->value => static::livingWithParents()->value,
            ResidentialSituation::boarder()->value => static::boarder()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'ownAHomeWithMortgage' => 'OwnAHomeWithMortgage',
            'ownAHomeWithoutMortgage' => 'OwnAHomeWithoutMortgage',
            'tenantWithoutMortgage' => 'TenantWithoutMortgage',
            'tenantWithMortgage' => 'TenantWithMortgage',
            'livingWithParents' => 'LivingWithParents',
            'boarder' => 'Boarder',
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }
}
