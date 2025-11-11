<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Enums;

enum EquifaxScoreRange: string
{
    case UltraPrime = '>= 990';

    case TierOne = '>= 800';

    case TierTwo = '>= 600';

    case TierThree = '>= 550';

    case TierFour = '>= 400';

    case BfsPlus = 'BFS Plus';
}
