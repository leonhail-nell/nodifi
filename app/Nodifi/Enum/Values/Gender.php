<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self male()
 * @method static self female()
 * @method static self other()
 * @method static bool isMale(int|string $value = null)
 * @method static bool isFemale(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Gender extends Value
{
    use MakeWhenFilled;
}
