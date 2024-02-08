<?php

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self accountant()
 * @method static self business()
 * @method static self landlord()
 * @method static self personal()
 * @method static bool isAccountant(int|string $value = null)
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isLandlord(int|string $value = null)
 * @method static bool isPersonal(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Reference extends Kind
{
    //
}
