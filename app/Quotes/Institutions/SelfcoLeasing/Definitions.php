<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\SelfcoLeasing;

interface Definitions
{
    /** @var array<string, array> */
    public const array BROKERAGE_LOADINGS = [
        '0.00' => [],
        '0.50' => [],
        '1.00' => [],
        '1.50' => [],
        '2.00' => [],
        '2.50' => [],
        '3.00' => [],
        '3.50' => [],
        '4.00' => [],
        '4.50' => [],
        '5.00' => [],
        '5.50' => [],
        '6.00' => [],
        '6.50' => [],
        '7.00' => [],
        '7.50' => [],
        '8.00' => [],
    ];

    public const float CHATTEL_MORTGAGE_LENDER_FEE = 495;

    public const float MAX_ALLOWABLE_LTV = 115;

    public const float MAXIMUM_BROKER_FEE = 1100;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 8;

    /** @var array<string, float> */
    public const array MULTIPLIER_RATES = [
        '5.50' => 0.50,
        '6.00' => 0.50,
        '6.50' => 1.00,
        '7.00' => 1.00,
        '7.50' => 1.50,
        '8.00' => 1.50,
    ];

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE = 745;

    /** @var array<string, float> */
    public const array REFERENCE_RATE_LOADINGS = [
        'Non Property Owner' => 1.25,
        'Asset > 20 years EOT' => 5,
        'Private Sales' => 1,
        'Sale/Hireback' => 2,
        'Asset > 15 Years EOT' => 2,
        'Asset > 10 years EOT' => 1,
        'ABN & GST < 24 months' => 3,
        'Loan Amount <= $25,000' => 2,
        'Loan Term > 60 months' => 1.25,
        'Prime Movers' => 1,
    ];
}
