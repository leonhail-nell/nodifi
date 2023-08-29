<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class HospitalityFinancedGoodsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\HospitalityFinancedGoodType[]|null */
    public ?array $hospitalityFinancedGood;
}
