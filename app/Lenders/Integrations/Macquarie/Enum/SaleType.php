<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\SaleType as NodifiSaleType;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self dealerWithAbn()
 * @method static self privateNoAbn()
 * @method static self privateWithAbn()
 * @method static self refinanceMacq()
 * @method static self refinanceOther()
 * @method static self saleAndBuyback()
 * @method static bool isDealerWithAbn(int|string $value = null)
 * @method static bool isPrivateNoAbn(int|string $value = null)
 * @method static bool isPrivateWithAbn(int|string $value = null)
 * @method static bool isRefinanceMacq(int|string $value = null)
 * @method static bool isRefinanceOther(int|string $value = null)
 * @method static bool isSaleAndBuyback(int|string $value = null)
 */
class SaleType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiSaleType::privateSale()->value => self::privateNoAbn()->value,
            NodifiSaleType::dealer()->value => self::dealerWithAbn()->value,
            NodifiSaleType::saleBuyback()->value => self::saleAndBuyback()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiSaleType::class;
    }

    protected static function values(): array
    {
        return [
            'dealerWithAbn' => 'DEALER_WITH_ABN',
            'privateNoAbn' => 'PRIVATE_NO_ABN',
            'privateWithAbn' => 'PRIVATE_WITH_ABN',
            'refinanceMacq' => 'REFINANCE_MACQ',
            'refinanceOther' => 'REFINANCE_OTHER',
            'saleAndBuyback' => 'SALE_AND_BUYBACK',
        ];
    }
}
