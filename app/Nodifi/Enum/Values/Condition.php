<?php

namespace App\Nodifi\Enum\Values;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self new()
 * @method static self demo()
 * @method static self used()
 * @method static self isNew(int|string $value = null)
 * @method static self isDemo(int|string $value = null)
 * @method static self isUsed(int|string $value = null)
 */
#[TypeScript]
class Condition extends Value
{
}
