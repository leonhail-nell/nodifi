<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Concerns\HasFinancedGoods;

final class MaterialHandlingFinancedGoodsType extends DataTransferObject
{
    use HasFinancedGoods;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\MaterialHandlingFinancedGoodType[]|null */
    public ?array $materialHandlingFinancedGood;
}
