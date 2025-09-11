<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CurrentPrevious: string
{
    case Current = 'Current';

    case Previous = 'Previous';

    public static function tryFromEquifax(?string $type): ?self
    {
        return match ($type) {
            'C' => self::Current,
            'P' => self::Previous,
            default => null,
        };
    }
}
