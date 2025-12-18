<?php

declare(strict_types=1);

namespace App\Enums\Leads;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BestTimeToContact: string
{
    case Morning = 'Morning';

    case Lunchtime = 'Lunchtime';

    case Afternoon = 'Afternoon';

    case Evening = 'Evening';

    case Other = 'Other';
}
