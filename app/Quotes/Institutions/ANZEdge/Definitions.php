<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\ANZEdge;

interface Definitions
{
    public const float COMMERCIAL_LENDER_FEE = 375.0;

    public const float CONSUMER_LENDER_FEE = 350.0;

    public const float MAX_AGE_AT_EOT = 12.0;

    public const float MAX_BROKER_FEE = 990.0;

    public const float MONTHLY_ACCOUNT_FEE = 0.0;

    public const float NEGATIVE_EQUITY = 0.2;

    public const float OVERS_RATE = 100.0;

    public const float PPSR = 6.0;

    public const float RISK_FEE = 0.0;
}
