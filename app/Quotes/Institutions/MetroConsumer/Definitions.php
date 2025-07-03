<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MetroConsumer;

interface Definitions
{
    public const float MAX_BROKER_FEE = 1760;

    public const float MIN_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 8.0;

    public const float OVERS_RATE = 0.96375;

    public const float PPSR = 6;

    public const float RISK_FEE = 0.0;

    public const array RATE_ADD_ONS = [
        'Non property owner' => [
            'Tier 1' => 1.0,
            'Tier 2' => 1.5,
            'Tier 3' => 2.0,
        ],
        'Electric Vehicle' => -1.0,
    ];
}
