<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Transmission: string
{
    use TriesFromNull, Values;

    case Automatic = 'Automatic';

    case CVT = 'CVT';

    case Manual = 'Manual';
}
