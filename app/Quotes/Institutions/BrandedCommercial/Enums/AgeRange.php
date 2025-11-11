<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Enums;

enum AgeRange: string
{
    case New = 'New';

    case UsedZeroToFourYears = 'Used 0-4';

    case UsedFiveToNineYears = 'Used 5-9';

    case UsedMoreThanNineYears = 'Used >9';
}
