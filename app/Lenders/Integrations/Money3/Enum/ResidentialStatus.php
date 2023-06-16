<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self boarding()
 * @method static self housingCommission()
 * @method static self livingWithParents()
 * @method static self mortgage()
 * @method static self homeOwner()
 * @method static self renting()
 * @method static self other()
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isHousingCommission(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isHomeOwner(int|string $value = null)
 * @method static bool isRenting(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class ResidentialStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            ResidentialSituation::boarder()->value => static::boarding()->value,
            ResidentialSituation::employerProvided()->value => static::other()->value,
            ResidentialSituation::livingWithParents()->value => static::livingWithParents()->value,
            ResidentialSituation::mortgageOwnerOccupied()->value => static::mortgage()->value,
            ResidentialSituation::ownOutright()->value => static::homeOwner()->value,
            ResidentialSituation::renterAgent()->value => static::renting()->value,
            ResidentialSituation::renterPrivate()->value => static::renting()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'boarding' => 'Boarding',
            'housingCommission' => 'Housing Commission',
            'livingWithParents' => 'Living with parents',
            'mortgage' => 'Mortgage',
            'homeOwner' => 'Home Owner',
            'renting' => 'Renting',
            'other' => 'Other',
        ];
    }
}
