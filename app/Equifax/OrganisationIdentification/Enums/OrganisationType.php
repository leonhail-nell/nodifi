<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Enums;

enum OrganisationType: string
{
    case Proprietary = 'PTY';

    case ProprietaryLimited = 'P/L';

    case NoLiability = 'N/L';

    case Incorporated = 'INC';

    case LimitedLiability = 'LTD';

    case RegisteredBody = 'R/B';

    case Wildcard = '*';

    public function toDisplayName(): string
    {
        return match ($this) {
            self::Proprietary => 'Company PTY',
            self::ProprietaryLimited => 'Company P/L',
            self::NoLiability => 'Company N/L',
            self::Incorporated => 'Company INC',
            self::LimitedLiability => 'Company LTD',
            self::RegisteredBody => 'Company R/B',
            self::Wildcard => 'Company',
        };
    }
}
