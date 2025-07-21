<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MetroConsumer\Enums;

enum VehicleAgeRange: string
{
    case New = 'New';

    case ZeroToTwoYears = '0-2 years';

    case ThreeToFiveYears = '3-5 years';

    case SixPlusYears = '6+ years';
}
