<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class MobileComputingFinancedGoodsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\MobileComputingFinancedGoodType[]|null */
    public ?array $mobileComputingFinancedGood;
}
