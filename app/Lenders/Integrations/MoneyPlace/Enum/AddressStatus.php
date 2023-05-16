<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation  as NodifiResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self homeOwnerWithMortgage()
 * @method static self homeOwnerWithoutMortgage()
 * @method static self renting()
 * @method static self boarding()
 * @method static self employerSupplied()
 * @method static self livingWithParents()
 * @method static bool isHomeOwnerWithMortgage(int|string $value = null)
 * @method static bool isHomeOwnerWithoutMortgage(int|string $value = null)
 * @method static bool isRenting(int|string $value = null)
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isEmployerSupplied(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 */
class AddressStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiResidentialSituation::mortgageOwnerOccupied()->value => static::homeOwnerWithMortgage()->value,
            NodifiResidentialSituation::ownOutright()->value => static::homeOwnerWithoutMortgage()->value,
            NodifiResidentialSituation::renterAgent()->value => static::renting()->value,
            NodifiResidentialSituation::renterPrivate()->value => static::renting()->value,
            NodifiResidentialSituation::boarder()->value => static::boarding()->value,
            NodifiResidentialSituation::employerProvided()->value => static::employerSupplied()->value,
            NodifiResidentialSituation::livingWithParents()->value => static::livingWithParents()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiResidentialSituation::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'homeOwnerWithMortgage' => 'home owner with mortgage',
            'homeOwnerWithoutMortgage' => 'home owner without mortgage',
            'renting' => 'renting',
            'boarding' => 'boarding',
            'employerSupplied' => 'employer supplied',
            'livingWithParents' => 'living with parents',
        ];
    }
}
