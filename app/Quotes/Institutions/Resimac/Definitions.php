<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Resimac;

interface Definitions
{
    public const float CONSUMER_FEE = 495; // lender fee

    public const float MAX_ALLOWABLE_LTV = 130; // percent

    public const float MAX_ALLOWABLE_RESIDUAL = 0;

    public const float MAX_RATE_LOADING = 4;

    public const float MINIMUM_BROKER_FEE = 0; // currency - $

    public const float MONTHLY_ACCOUNT_FEE = 4.95; // currency - $

    public const float PPSR = 12; // currency - $

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_LEASE_BACK = 200;

    /** @var array<string, float> */
    public const array RATE_DISCOUNTS = [
        'EV Discount' => -0.1,
        'Premium Plus' => -0.25,
    ];

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        'Private Sale' => 2.0,
        'Asset Age > 15yrs EOT' => 2.0,
        'Prime Mover' => 2.0,
        'Classic Cars' => 2.0,
    ];

    /** @var array<string|int, float> */
    public const array RESIDUAL_TABLE = [
        '12' => 50,
        '24' => 50,
        '36' => 50,
        '48' => 40,
        '60' => 30,
        '>60' => 0,
    ];
}
