<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self renting()
 * @method static self boarding()
 * @method static self ownedOutright()
 * @method static self ownedUnderFinance()
 * @method static self livingWithRelatives()
 * @method static self employerProvided()
 * @method static self caravanPark()
 * @method static self hotelOrHostel()
 * @method static bool isRenting(int|string $value = null)
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isOwnedoutright(int|string $value = null)
 * @method static bool isOwnedunderfinance(int|string $value = null)
 * @method static bool isLivingwithRelatives(int|string $value = null)
 * @method static bool isEmployerprovided(int|string $value = null)
 * @method static bool isCaravanpark(int|string $value = null)
 * @method static bool isHotelorhostel(int|string $value = null)
 */
class ResidentialStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            ResidentialSituation::boarder()->value => static::boarding()->value,
            ResidentialSituation::employerProvided()->value => static::employerProvided()->value,
            ResidentialSituation::livingWithParents()->value => static::livingWithRelatives()->value,
            ResidentialSituation::mortgageOwnerOccupied()->value => static::ownedUnderFinance()->value,
            ResidentialSituation::ownOutright()->value => static::ownedOutright()->value,
            ResidentialSituation::renterAgent()->value => static::renting()->value,
            ResidentialSituation::renterPrivate()->value => static::renting()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'renting' => 'renting',
            'boarding' => 'boarding',
            'ownedOutright' => 'owned_outright',
            'ownedUnderFinance' => 'owned_under_finance',
            'livingWithRelatives' => 'living_with_relatives',
            'employerProvided' => 'employer_provided',
            'caravanPark' => 'caravan_park',
            'hotelOrHostel' => 'hotel_or_hostel',
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }
}
