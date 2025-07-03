<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Metro;

interface Definitions
{
    public const float MAX_ALLOWABLE_LTV = 110;

    public const float MINIMUM_LENDER_FEE = 275;

    public const float MAXIMUM_LENDER_FEE = 450;

    public const float MONTHLY_ACCOUNT_FEE = 0;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_FEE = 100;

    /** @var array<string, float> */
    public const array RATE_DISCOUNTS = [
        'Electric Vehicle' => -1.0,
        'Solar Equipment' => -1.0,
    ];

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        'Asset older than 5 years at beginning of term' => 0.75,
        'Asset older than 10 years at end of term' => 0.75,
        'Private Sale' => 0.75,
        'Sale / Hire back < 90 Days' => 0.75,
        'Other Equipment' => 2.0,
        'Non-Property Owner' => 1.0,
    ];
}
