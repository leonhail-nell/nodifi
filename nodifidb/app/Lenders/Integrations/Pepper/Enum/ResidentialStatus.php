<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation as NodifiResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self buyer()
 * @method static self owner()
 * @method static self renter()
 * @method static self boarder()
 * @method static self rentFree()
 * @method static self rentBuy()
 * @method static self lifeTenure()
 * @method static self livingWithParents()
 * @method static self other()
 * @method static bool isBuyer(int|string $value = null)
 * @method static bool isOwner(int|string $value = null)
 * @method static bool isRenter(int|string $value = null)
 * @method static bool isBoarder(int|string $value = null)
 * @method static bool isRentFree(int|string $value = null)
 * @method static bool isRentBuy(int|string $value = null)
 * @method static bool isLifeTenure(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class ResidentialStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiResidentialSituation::boarder()->value => static::boarder()->value,
            NodifiResidentialSituation::employerProvided()->value => static::other()->value,
            NodifiResidentialSituation::livingWithParents()->value => static::livingWithParents()->value,
            NodifiResidentialSituation::mortgageOwnerOccupied()->value => static::buyer()->value,
            NodifiResidentialSituation::ownOutright()->value => static::owner()->value,
            NodifiResidentialSituation::renterAgent()->value => static::renter()->value,
            NodifiResidentialSituation::renterPrivate()->value => static::renter()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiResidentialSituation::class;
    }

    protected static function values(): array
    {
        return [
            'buyer' => 'Buyer',
            'owner' => 'Owner',
            'renter' => 'Renter',
            'boarder' => 'Boarder',
            'rentFree' => 'RentFree',
            'rentBuy' => 'RentBuy',
            'lifeTenure' => 'LifeTenure',
            'livingWithParents' => 'LivingwithParents',
            'other' => 'Other',
        ];
    }
}
