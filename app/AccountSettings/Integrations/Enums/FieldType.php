<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FieldType: string
{
    case Text = 'Text';

    case Select = 'Select';

    case Phone = 'Phone';

    case Email = 'Email';

    case Password = 'Password';
}
