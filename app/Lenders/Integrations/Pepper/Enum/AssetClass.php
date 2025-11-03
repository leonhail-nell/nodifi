<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\SaleType;
use InvalidArgumentException;
use Spatie\Enum\Enum;

/**
 * @method static self new()
 * @method static self used()
 * @method static self demo()
 * @method static bool isNew(int|string $value = null)
 * @method static bool isUsed(int|string $value = null)
 * @method static bool isDemo(int|string $value = null)
 */
class AssetClass extends Enum
{
    public static function fromPurchase(Purchase $purchase): self
    {
        $saleType = SaleType::tryFromNull($purchase->application?->loan?->sale_type);

        $condition = Condition::tryFromNull($purchase->condition);

        return match (true) {
            $saleType?->isPrivateSale(),
            $condition?->isUsed() => self::used(),
            $condition?->isNew() => self::new(),
            default => throw new InvalidArgumentException('The `class` must not be null.'),
        };
    }

    protected static function values(): array
    {
        return [
            'new' => 'New',
            'used' => 'Used',
            'demo' => 'Demo',
        ];
    }
}
