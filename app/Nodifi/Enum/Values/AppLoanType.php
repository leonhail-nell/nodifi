<?php

namespace App\Nodifi\Enum\Values;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self commercialAsset()
 * @method static self consumerAsset()
 * @method static self businessFunding()
 * @method static self personalLoan()
 * @method static self noDoc()
 * @method static bool isCommercialAsset(int|string $value = null)
 * @method static bool isConsumerAsset(int|string $value = null)
 * @method static bool isBusinessFunding(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isNoDoc(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class AppLoanType extends Value
{
}
