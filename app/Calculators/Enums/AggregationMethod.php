<?php

declare(strict_types=1);

namespace App\Calculators\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AggregationMethod: string
{
    case Automatic = 'automatic';

    case Manual = 'manual';
}
