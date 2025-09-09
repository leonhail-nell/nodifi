<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\Nodifi\Enum\Values\IncomeSituation;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CurrentPrevious: string
{
    case Current = 'Current';

    case Previous = 'Previous';

    public function toIncomeSituation(): IncomeSituation
    {
        return match ($this) {
            self::Current => IncomeSituation::current(),
            self::Previous => IncomeSituation::previous(),
        };
    }
}
