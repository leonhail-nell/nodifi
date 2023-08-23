<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\SaleType as NodifiSaleType;
use Spatie\Enum\Enum;

/**
 * @method static self assetSupplier()
 * @method static self privateSale()
 * @method static self refinance()
 * @method static bool isAssetSupplier(int|string $value = null)
 * @method static bool isPrivateSale(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 */
class SupplierType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiSaleType::dealer()->value => static::assetSupplier()->value,
            NodifiSaleType::privateSale()->value => static::privateSale()->value,
            NodifiSaleType::refinance()->value => static::refinance()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiSaleType::class;
    }

    protected static function values(): array
    {
        return [
            'assetSupplier' => 'AssetSupplier',
            'privateSale' => 'PrivateSale',
            'refinance' => 'Refinance',
        ];
    }
}
