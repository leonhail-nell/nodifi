<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum SearchMethod: string
{
    use TriesFromNull;

    case RegistrationNumber = 'Registration Number';

    case SerialNumber = 'Serial Number';
}
