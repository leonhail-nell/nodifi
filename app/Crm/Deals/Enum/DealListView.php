<?php

declare(strict_types=1);

namespace App\Crm\Deals\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum DealListView: string
{
    case All = 'all';

    case RecentlyViewed = 'recentlyViewed';

    case MyOpenDeals = 'myOpenDeals';

    case MyNew = 'myNew';

    case MyReview = 'myReview';

    case MySubmitted = 'mySubmitted';

    case MyApproved = 'myApproved';

    case MyCommitted = 'myCommitted';

    case MySettlements = 'mySettlements';
}
