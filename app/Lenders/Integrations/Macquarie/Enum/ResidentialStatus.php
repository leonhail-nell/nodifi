<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self ownProperty()
 * @method static self ownMortgaged()
 * @method static self livingWithRelatives()
 * @method static self boarding()
 * @method static self renting()
 * @method static bool isOwnProperty(int|string $value = null)
 * @method static bool isOwnMortgaged(int|string $value = null)
 * @method static bool isLivingWithRelatives(int|string $value = null)
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isRenting(int|string $value = null)
 */
class ResidentialStatus extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            ResidentialSituation::boarder()->value => static::boarding()->value,
            ResidentialSituation::employerProvided()->value => static::boarding()->value,
            ResidentialSituation::livingWithParents()->value => static::livingWithRelatives()->value,
            ResidentialSituation::mortgageOwnerOccupied()->value => static::ownMortgaged()->value,
            ResidentialSituation::ownOutright()->value => static::ownProperty()->value,
            ResidentialSituation::renterAgent()->value => static::renting()->value,
            ResidentialSituation::renterPrivate()->value => static::renting()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }

    protected static function values(): array
    {
        return [
            'ownProperty' => 'OWN_PROPERTY',
            'ownMortgaged' => 'OWN_MORTGAGED',
            'livingWithRelatives' => 'LIVING_WITH_RELATIVES',
            'boarding' => 'BOARDING',
            'renting' => 'RENTING',
        ];
    }
}
