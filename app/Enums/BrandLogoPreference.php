<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BrandLogoPreference: string
{
    use Options, TriesFromNull;

    case Light = 'light';

    case Dark = 'dark';
}
