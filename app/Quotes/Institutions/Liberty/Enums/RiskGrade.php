<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Liberty\Enums;

enum RiskGrade: string
{
    case ExcellentPlus = 'AAA';

    case Excellent = 'AA';

    case VeryGoodPlus = 'A+';

    case VeryGood = 'A';

    case GoodPlus = 'B+';

    case Good = 'B';

    case HighRisk = 'C';
}
