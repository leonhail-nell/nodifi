<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Liberty\Enums;

enum AssetAge: string
{
    case New = 'New';

    case RecentUsed = 'Used - 0-4 Years';

    case MidAgeUsed = 'Used - 5-9 Years';

    case OldUsed = 'Used - 10+ Years';

    case TermLong = '60+ months';

    case Term48Months = '48 months';

    case Term36Months = '36 months';

    case Term24Months = '24 months';
}
