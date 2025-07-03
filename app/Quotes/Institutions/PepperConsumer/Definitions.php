<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\PepperConsumer;

interface Definitions
{
    public const float ESTABLISHMENT_FEE = 499;

    public const float PPSR = 6.00;

    public const float RISK_FEE = 0.0;

    public const float MONTHLY_ACCOUNT_FEE = 8.90;

    /** @var array<string, float> */
    public const array OVERS_RATES = [
        'A' => .90,
        'B' => .85,
        'C' => .80,
        'Non Asset Broker' => .45,
    ];
}
