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

    public const float MAX_LEND_BOARDER_CREDIT_SCORE_LOW = 30_000.0;

    public const float MAX_LEND_BOARDER_CREDIT_SCORE_STANDARD = 150_000.0;

    public const float MAX_LEND_MOTOR_VEHICLE = 20_000.0;

    public const float MAX_LEND_CARAVAN_CAMPER_TRAILER = 30_000.0;

    public const float MAX_LEND_MOTORBIKE = 50_000.0;

    public const float MAX_LEND_LVR_DEFAULT = 150_000.0;

    public const float MAX_LEND_DEALER_LVR_DEFAULT = 150_000.0;

    public const float MAX_LEND_PRIVATE_SALE_LVR_DEFAULT = 150_000.0;

    public const float MAX_LEND_CREDIT_SCORE_DEFAULT = 150_000.0;

    public const float MAX_LEND_CREDIT_SCORE_STANDARD = 30_000.0;

    public const float MAX_LEND_PRIVATE_SALE_DEFAULT = 150_000.0;

    public const float MAX_LEND_PRIVATE_SALE_STANDARD = 100_000.0;

    public const float MAX_LEND_TIER_3_DEFAULT = 150_000.0;

    public const float MAX_LEND_TIER_3_STANDARD = 40_000.0;

    public const float MAX_LEND_PROPERTY_OWNER = 150_000.0;

    public const float MAX_LEND_LIVING_WITH_OTHERS = 30_000.0;

    public const float MAX_LEND_NON_PROPERTY_OWNER = 100000.0;

    public const float MAX_LEND_TIER_1 = 150_000.0;

    public const float MAX_LEND_TIER_2 = 150_000.0;

    public const float MAX_LEND_TIER_3 = 50_000.0;

    public const float MAX_LEND_OVER_125K_DEFAULT = 125_000.0;

    public const float MAX_LEND_OVER_125K_STANDARD = 150_000.0;

    public const int MAX_ALLOWABLE_LOAN_SIZE_TIER_2 = 100_000;

    public const float MONTHLY_ACCOUNT_FEE = 9.9;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float ELECTRIC_VEHICLE_DISCOUNT = -.50;

    public const float ASSET_AGE_RATE_LOADING = 2.0;

    public const float YEAR_TERM_RATE_LOADING = .50;

    public const float PRIVATE_SALE_RATE_LOADING = .50;
}
