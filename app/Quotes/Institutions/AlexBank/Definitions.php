<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AlexBank;

interface Definitions
{
    public const float LENDER_FEE = 295.0;

    public const float MAX_ALLOWABLE_LTV = 120.0;

    public const float MAX_ALLOWABLE_RESIDUAL = 0.0;

    public const float MONTHLY_ACCOUNT_FEE = 0.0;

    public const float PPSR = 0.0;

    public const float RISK_FEE = 0.0;

    /** @var array<string, float> */
    public const array RATE_ADD_ONS = [
        'green vehicle discount' => -1.0,
        '6 and 7 year term loading' => 2.5,
    ];
}
