<?php

declare(strict_types=1);

namespace App\Embr\Enum;

enum CreditRating: string
{
    case Excellent = 'Excellent';

    case Good = 'Good';

    case Average = 'Average';

    case BelowAverage = 'Below Average';

    case Poor = 'Poor';

    case Unknkown = "Don't Know";
}
