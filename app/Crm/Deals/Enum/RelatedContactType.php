<?php

declare(strict_types=1);

namespace App\Crm\Deals\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum RelatedContactType: string
{
    case Individual = 'individual';

    case Organisation = 'organisation';
}
