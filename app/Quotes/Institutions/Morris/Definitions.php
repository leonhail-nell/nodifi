<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Morris;

interface Definitions
{
    public const int LENDER_FEE_NON_DEALER = 195;

    public const int LENDER_FEE_PRIMARY = 795;

    public const int LENDER_FEE_PREMIUM = 1395;

    public const int LENDER_FEE_PREMIUM_PLUS = 1495;

    public const int LENDER_FEE_STREAMLINE = 895;

    public const float MAX_BROKER_FEE = 0;

    public const float MIN_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 7.95;

    public const float PPSR = 55;

    public const float RISK_FEE = 0.0;

    /** @var array<string, array<string|int, float>> */
    public const array RESIDUAL_TABLE = [
        'Streamline and Primary' => [
            '12' => 50,
            '24' => 50,
            '36' => 50,
            '48' => 40,
            '60' => 30,
            '>60' => 0,
        ],
        'Prem and Prem Plus' => [
            '12' => 30,
            '24' => 30,
            '36' => 30,
            '48' => 30,
            '60' => 30,
            '>60' => 0,
        ],
    ];
}
