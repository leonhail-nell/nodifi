<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self assetFinance()
 * @method static self propertyFinance()
 * @method static self unsecured()
 * @method static self novatedLease()
 * @method static self unknown()
 * @method static bool isAssetFinance(int|string $value = null)
 * @method static bool isPropertyFinance(int|string $value = null)
 * @method static bool isUnsecured(int|string $value = null)
 * @method static bool isNovatedLease(int|string $value = null)
 * @method static bool isUnknown(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class LoanType extends Value
{
    use TriesFromNull;
}
