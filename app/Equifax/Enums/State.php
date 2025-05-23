<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\From;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum State: string
{
    use From;
    use TriesFromNull;

    case AustralianCapitalTerritory = 'ACT';

    case NewSouthWales = 'NSW';

    case NorthernTerritory = 'NT';

    case NewZealand = 'NZ';

    case Queensland = 'QLD';

    case SouthAustralia = 'SA';

    case Tasmania = 'TAS';

    case Victoria = 'VIC';

    case WesternAustralia = 'WA';
}
