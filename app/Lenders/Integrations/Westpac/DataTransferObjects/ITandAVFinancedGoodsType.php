<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Concerns\HasFinancedGoods;

final class ITandAVFinancedGoodsType extends DataTransferObject
{
    use HasFinancedGoods;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ITandAVFinancedGoodType[]|null */
    public ?array $ITandAVFinancedGood;

    protected static function purchaseKey(): string
    {
        return 'ITandAVFinancedGood';
    }
}
