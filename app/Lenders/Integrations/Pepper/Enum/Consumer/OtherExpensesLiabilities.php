<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation as NodifiResidentialSituation;
use Spatie\Enum\Enum;

/**
 * @method static self housing()
 * @method static bool isHousing(int|string $value = null)
 */
class OtherExpensesLiabilities extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiResidentialSituation::boarder()->value => static::housing()->value,
            NodifiResidentialSituation::employerProvided()->value => static::housing()->value,
            NodifiResidentialSituation::livingWithParents()->value => static::housing()->value,
            NodifiResidentialSituation::mortgageOwnerOccupied()->value => static::housing()->value,
            NodifiResidentialSituation::ownOutright()->value => static::housing()->value,
            NodifiResidentialSituation::renterAgent()->value => static::housing()->value,
            NodifiResidentialSituation::renterPrivate()->value => static::housing()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiResidentialSituation::class;
    }

    protected static function values(): array
    {
        return [
            'housing' => 'Housing',
        ];
    }
}
