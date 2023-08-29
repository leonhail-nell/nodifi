<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class OtherFinancedGoodsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\OtherFinancedGoodType[]|null */
    public ?array $otherFinancedGood;
}
