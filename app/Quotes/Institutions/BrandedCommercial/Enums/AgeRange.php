<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Enums;

enum AgeRange: string
{
    case NewAndDemo = 'New and Demo';

    case FiveYearsAndNewer = '5 years and newer';

    case SixYearsAndNewer = '6 years and newer';

    case BfsPlus = 'BFS Plus';
}
