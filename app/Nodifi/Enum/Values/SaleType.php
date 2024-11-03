<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\Enums\Purchases\VendorType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self dealer()
 * @method static self privateSale()
 * @method static self refinance()
 * @method static self saleBuyback()
 * @method static self preApproval()
 * @method static self purchase()
 * @method static self topup()
 * @method static self variation()
 * @method static bool isDealer(int|string $value = null)
 * @method static bool isPrivateSale(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 * @method static bool isSaleBuyback(int|string $value = null)
 * @method static bool isPreApproval(int|string $value = null)
 * @method static bool isPurchase(int|string $value = null)
 * @method static bool isTopup(int|string $value = null)
 * @method static bool isVariation(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class SaleType extends Value
{
    use TriesFromNull;

    public static function fromVendorType(?VendorType $vendorType): ?self
    {
        return match ($vendorType) {
            VendorType::Dealer => static::dealer(),
            VendorType::Private => static::privateSale(),
            default => null,
        };
    }
}
