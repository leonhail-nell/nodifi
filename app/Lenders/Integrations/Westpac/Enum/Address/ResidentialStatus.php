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
            ResidentialSituation::boarder()->value => self::Rent->value,
            ResidentialSituation::employerProvided()->value => self::Other->value,
            ResidentialSituation::livingWithParents()->value => self::LivesWithParents->value,
            ResidentialSituation::mortgageOwnerOccupied()->value => self::Mortgage->value,
            ResidentialSituation::ownOutright()->value => self::OwnsOutright->value,
            ResidentialSituation::renterAgent()->value => self::Rent->value,
            ResidentialSituation::renterPrivate()->value => self::Rent->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ResidentialSituation::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::OwnsOutright => 'Owns outright',
            self::Mortgage => 'Mortgage/Buy',
            self::Rent => 'Rent/Board',
            self::LivesWithParents => 'Lives with Parents',
            self::LivesWithRelatives => 'Lives with Relatives',
            self::Other => 'Other',
            self::Unknown => 'Unknown',
            default => $this->value
        };
    }
}
