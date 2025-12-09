<?php

declare(strict_types=1);

namespace App\Crm\Collections\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CollectionListView: string
{
    case AllGroups = 'allGroups';

    public function isAllGroups(): bool
    {
        // Written like this because otherwise Stan complains
        // because there's only a single enum variant
        return match ($this) {
            self::AllGroups => true,
        };
    }
}
