<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Enums;

enum AllowableResidualYears: string
{
    case UpToThreeYears = 'Up to 3 years';

    case ThreeToFiveYears = '3-5 years';
}
