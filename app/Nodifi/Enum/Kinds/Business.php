<?php

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self company()
 * @method static self partnership()
 * @method static self trust()
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isTrust(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Business extends Kind
{
}
