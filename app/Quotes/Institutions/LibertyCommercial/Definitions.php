<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\LibertyCommercial;

interface Definitions
{
    public const float LENDER_ESTABLISHMENT_FEE = 595;

    /** @var array<string, float> */
    public const array MAXIMUM_RATE_ADDONS = [
        'A tiers' => 6,
        'Non A tiers' => 10,
    ];

    public const int MAX_AGE_EOT = 20;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 10;

    public const float PPSR = 8;
}
