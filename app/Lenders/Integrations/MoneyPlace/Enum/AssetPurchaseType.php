<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\SaleType  as NodifiSaleType;
use Spatie\Enum\Enum;

/**
 * @method static self dealer()
 * @method static self private()
 * @method static self refinance()
 * @method static bool isDealer(int|string $value = null)
 * @method static bool isPrivate(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 */
class AssetPurchaseType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiSaleType::dealer()->value => static::dealer()->value,
            NodifiSaleType::preApproval()->value => static::dealer()->value,
            NodifiSaleType::purchase()->value => static::dealer()->value,
            NodifiSaleType::privateSale()->value => static::private()->value,
            NodifiSaleType::saleBuyback()->value => static::private()->value,
            NodifiSaleType::refinance()->value => static::refinance()->value,
            NodifiSaleType::topup()->value => static::refinance()->value,
            NodifiSaleType::variation()->value => static::refinance()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiSaleType::class;
    }
}
