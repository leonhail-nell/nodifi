<?php

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self company()
 * @method static self partnership()
 * @method static self trust()
 * @method static self individual()
 * @method static self soleTrader()
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isTrust(int|string $value = null)
 * @method static bool isIndividual(int|string $value = null)
 * @method static bool isSoleTrader(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Loan extends Kind
{
}
