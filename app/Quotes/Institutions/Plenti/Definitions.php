<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Plenti;

interface Definitions
{
    public const int MAX_ALLOWABLE_LOAN_SIZE_DEALER = 30_000;

    public const int MAX_ALLOWABLE_LOAN_SIZE_GST = 40_000;

    public const int MAX_ALLOWABLE_LOAN_SIZE_NON_PRIVATE = 150_000;

    public const int MAX_ALLOWABLE_LOAN_SIZE_PRIVATE = 100_000;

    public const int MAX_ALLOWABLE_LOAN_SIZE_TIER_1 = 150_000;

    public const int MAX_ALLOWABLE_LOAN_SIZE_TIER_2 = 100_000;

    public const float MONTHLY_ACCOUNT_FEE = 9.9;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        '7 year term' => .50,
        'Caravan (non asset backed)' => .75,
        'MotorBike' => 1.0,
        'Asset Age at EOT over 15 years' => 2.0,
        'Electric Vehicle Disount' => -.50,
    ];
}
