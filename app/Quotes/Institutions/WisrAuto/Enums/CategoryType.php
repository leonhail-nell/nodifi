<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\WisrAuto\Enums;

use App\Nodifi\Enum\Values\ResidentialSituation;

enum CategoryType: string
{
    case HomeOwner = 'Home Owner';

    case Renters = 'Renters';

    case BoarderLivingAtHome = 'Boarder or Living at Home';

    public static function fromResidentialSituation(?ResidentialSituation $residentialSituation): self
    {
        return match (true) {
            $residentialSituation?->isPropertyOwner() => self::HomeOwner,
            $residentialSituation?->isRenterAgent() || $residentialSituation?->isRenterPrivate() => self::Renters,
            default => self::BoarderLivingAtHome,
        };
    }
}
