<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\PlentiAutoMortgage;

interface Definitions
{
    public const float MONTHLY_ACCOUNT_FEE = 9.90;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        'caravanNonAssetBacked' => .75,
        'motorbike' => 1.0,
        'assetAgeEot15years' => 2.0,
        'sevenYearTerm' => .5,
        'electricVehicleDiscount' => -.50,
    ];
}
