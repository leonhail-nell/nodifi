<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Dynamoney;

interface Definitions
{
    public const float CHATTEL_MORTGAGE_LENDER_FEE = 495;

    public const float MAXIMUM_BROKER_FEE = 990;

    public const float MAX_BALLOON_PERCENTAGE = 30;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 0;

    public const int PAYMENT_TERMS = 1;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE = 790;

    public const float PROMO_RATE = 6.89;

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        'Director Score < 500' => 2.0,
        'Private Sale' => 1.0,
        'Yellow Goods' => 0.5,
        'Non-property owner' => 1.25,
        'ABN/GST age < 24 months' => 2.0,
        'Paid adverse' => 1.0,
    ];
}
