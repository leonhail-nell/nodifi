<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ApplicationFormType: string
{
    case Business = 'business';

    case Individual = 'individual';

    case Commercial = 'commercial';
}
