<?php

declare(strict_types=1);

namespace App\Crm\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum EntityType: string
{
    case Individual = 'Individual';

    case Organisation = 'Organisation';
}
