<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Address;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ResidentialSituation;

enum ResidentialStatus: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case OwnsOutright = 'OwnsOutright';

    case Mortgage = 'Mortgage';

    case Rent = 'Rent';

    case LivesWithParents = 'LivesWithParents';

    case LivesWithRelatives = 'LivesWithRelatives';

    case Other = 'Other';

    case Unknown = 'Unknown';

    public static function map(): array
    {
        return [
            ResidentialSituation::boarder()->value => static::Rent->value,
            ResidentialSituation::employerProvided()->value => static::Other->value,
            ResidentialSituation::livingWithParents()->value => static::LivesWithParents->value,
            ResidentialSituation::mortgageOwnerOccupied()->value => static::Mortgage->value,
            ResidentialSituation::ownOutright()->value => static::OwnsOutright->value,
            ResidentialSituation::renterAgent()->value => static::Rent->value,
            ResidentialSituation::renterPrivate()->value => static::Rent->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }

    public function label(): string
    {
        return match ($this) {
            static::OwnsOutright => 'Owns outright',
            static::Mortgage => 'Mortgage/Buy',
            static::Rent => 'Rent/Board',
            static::LivesWithParents => 'Lives with Parents',
            static::LivesWithRelatives => 'Lives with Relatives',
            static::Other => 'Other',
            static::Unknown => 'Unknown',
            default => $this->value
        };
    }
}
