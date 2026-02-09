<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ListViewOption: string
{
    case All = 'all';

    case RecentlyViewed = 'recentlyViewed';

    case AllIntroducers = 'allIntroducers';

    case UpcomingBirthdays = 'upcomingBirthdays';

    public function isAll(): bool
    {
        return $this === self::All;
    }

    public function isRecentlyViewed(): bool
    {
        return $this === self::RecentlyViewed;
    }

    public function isAllIntroducers(): bool
    {
        return $this === self::AllIntroducers;
    }

    public function isUpcomingBirthdays(): bool
    {
        return $this === self::UpcomingBirthdays;
    }
}
