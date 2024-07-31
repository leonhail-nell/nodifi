<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[Typescript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FinancialMethod: string
{
    case Percentage = '%';

    case Dollar = '$';
}
