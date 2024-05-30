<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AuState: string
{
    use Options;

    case ACT = 'ACT';

    case NSW = 'NSW';

    case NT = 'NT';

    case QLD = 'QLD';

    case SA = 'SA';

    case TAS = 'TAS';

    case VIC = 'VIC';

    case WA = 'WA';
}
