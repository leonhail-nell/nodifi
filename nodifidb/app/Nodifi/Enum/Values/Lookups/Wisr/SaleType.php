<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\SaleType as NodifiSaleType;
use Spatie\Enum\Enum;

/**
 * @method static self dealer()
 * @method static self private()
 * @method static self refinance()
 *
 * @method static bool isDealer(int|string $value = null)
 * @method static bool isPrivate(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 */
class SaleType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiSaleType::dealer()->value => static::dealer()->value,
            NodifiSaleType::privateSale()->value => static::private()->value,
            NodifiSaleType::refinance()->value => static::refinance()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiSaleType::class;
    }
}
