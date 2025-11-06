<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\PlentiAutoMortgage;

interface Definitions
{
    public const float DEFAULT_MAX_ALLOWABLE_LEND = 150_000;

    public const float MAX_ALLOWABLE_LEND_OVER_LVR_MOTOR_VEHICLE = 50_000;

    public const float MAX_ALLOWABLE_LEND_OVER_LVR_CARAVAN = 30_000;

    public const float MAX_ALLOWABLE_LEND_OVER_LVR_MOTORBIKE = 20_000;

    public const float MAX_ALLOWABLE_LEND_PRIVATE_SALE = 100_000;

    public const float MAX_ALLOWABLE_LEND_TIER_3 = 40_000;

    public const float MAX_ALLOWABLE_LEND_NON_OWNER = 100_000;

    public const float MAX_ALLOWABLE_LEND_LIVING_WITH_OTHERS = 30_000;

    public const float MAX_ALLOWABLE_LEND_LEISURE_ASSETS = 110_000;

    public const float MAX_ALLOWABLE_LEND_ASSET_MOTORBIKE = 50_000;

    public const float MONTHLY_ACCOUNT_FEE = 14.90;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float RATE_DISCOUNT_ELECTRIC_VEHICLE = -0.5;

    public const float RATE_LOADINGS_CARAVAN_NON_ASSET_BACKED = 0.75;

    public const float RATE_LOADINGS_MOTORBIKE = 1;

    public const float RATE_LOADINGS_ASSET_AGE_EOT_15_YEARS = 2;

    public const float RATE_LOADINGS_SEVEN_YEARS_TERM = 0.5;
}
