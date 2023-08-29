<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CleaningFinancedGoodType extends FinancedGoodType
{
    public ?string $assetCondition;
}
