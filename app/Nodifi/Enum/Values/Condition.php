<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self new()
 * @method static self demo()
 * @method static self used()
 * @method static bool isNew(int|string $value = null)
 * @method static bool isDemo(int|string $value = null)
 * @method static bool isUsed(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Condition extends Value
{
    use TriesFromNull;
}
