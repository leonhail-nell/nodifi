<?php

declare(strict_types=1);

namespace App\Enums\Scenarios;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ScenarioType: string
{
    case Consumer = 'Consumer';

    case Commercial = 'Commercial';
}
