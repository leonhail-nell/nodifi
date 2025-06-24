<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\NowFinance\Enums;

enum VehicleAge: string
{
    case New = 'New';

    case LessThanTwoYears = '<2 years';

    case TwoToFourYears = '2-4 Years';

    case FivePlusYears = '5+ Years';
}
