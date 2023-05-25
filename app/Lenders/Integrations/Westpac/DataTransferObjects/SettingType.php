<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;

final class SettingType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $luxuryCarTaxThreshold;

    public ?Money $depLimit;

    public ?float $minShadingThreshold;

    public ?float $maxShadingThreshold;

    public ?float $GSTRate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
