<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraCommercial\Enums;

enum AgeRange: string
{
    case ZeroToTenYears = '0-10 yrs';

    case TenToFifteenYears = '10-15 yrs';

    case FifteenToTwentyYears = '15-20 yrs';

    case TwentyPlusYears = '20+ yrs';

    case AllAges = 'All ages';
}
