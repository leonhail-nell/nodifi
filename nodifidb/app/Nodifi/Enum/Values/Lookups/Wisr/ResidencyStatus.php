<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self boarder()
 * @method static self buyer()
 * @method static self employer()
 * @method static self livingWithParents()
 * @method static self owner()
 * @method static self renter()
 * @method static bool isBoarder(int|string $value = null)
 * @method static bool isBuyer(int|string $value = null)
 * @method static bool isEmployer(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isOwner(int|string $value = null)
 * @method static bool isRenter(int|string $value = null)
 */
class ResidencyStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            ResidentialSituation::boarder()->value => static::boarder()->value,
            ResidentialSituation::employerProvided()->value => static::employer()->value,
            ResidentialSituation::livingWithParents()->value => static::livingWithParents()->value,
            ResidentialSituation::mortgageOwnerOccupied()->value => static::buyer()->value,
            ResidentialSituation::ownOutright()->value => static::owner()->value,
            ResidentialSituation::renterAgent()->value => static::renter()->value,
            ResidentialSituation::renterPrivate()->value => static::renter()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }

    protected static function values(): array
    {
        return [
            'livingWithParents' => 'living-with-parents',
        ];
    }
}
