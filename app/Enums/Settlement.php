<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Settlement: string
{
    use TriesFromNull;

    case Asap = 'ASAP';

    case Days7 = '7 Days';

    case Days14 = '14 Days';

    case Days30 = '30 Days';

    case Days30Plus = '30 Days Plus';
}
