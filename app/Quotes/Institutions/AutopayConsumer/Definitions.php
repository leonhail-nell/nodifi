<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AutopayConsumer;

interface Definitions
{
    public const float MAXIMUM_BROKER_FEE = 1490;

    public const float MAXIMUM_RATE = 2.0;

    public const float MAX_ALLOWABLE_LTV = 130;

    /** @var array<string, float> */
    public const array MAX_BROKERAGE_PERCENT = [
        'Asset Broker' => 5,
        'Mortgage Broker' => 2,
    ];

    public const float MINIMUM_TERM = 36;

    public const float MONTHLY_ACCOUNT_FEE = 12.50;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        'Age of Vehicle' => 1.5,
        'Non property owner' => 1.5,
        'Full Electric' => -1.0,
    ];
}
