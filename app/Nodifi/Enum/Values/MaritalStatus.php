<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self married()
 * @method static self deFacto()
 * @method static self single()
 * @method static self separated()
 * @method static self divorced()
 * @method static self widowed()
 * @method static self other()
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isDeFacto(int|string $value = null)
 * @method static bool isSingle(int|string $value = null)
 * @method static bool isSeparated(int|string $value = null)
 * @method static bool isDivorced(int|string $value = null)
 * @method static bool isWidowed(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class MaritalStatus extends Value
{
    use MakeWhenFilled;
}
