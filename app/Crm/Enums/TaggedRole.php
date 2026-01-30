<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum TaggedRole: string
{
    case Client = 'Client';

    case Introducer = 'Introducer';

    case Supplier = 'Supplier';
}
