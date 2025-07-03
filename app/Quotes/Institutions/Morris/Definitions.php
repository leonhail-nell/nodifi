<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Morris;

interface Definitions
{
    /** @var array<int, float> */
    public const array LENDER_FEE_TABLE = [
        '75000' => 595,
        '100000' => 795,
        '125000' => 1095,
        '175000' => 1345,
    ];

    public const float MAX_BROKER_FEE = 0;

    public const float MIN_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 0;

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
