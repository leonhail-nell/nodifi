<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Dynamoney;

interface Definitions
{
    public const float CHATTEL_MORTGAGE_LENDER_FEE = 495;

    public const float MAXIMUM_BROKER_FEE = 990;

    public const int MAXIMUM_AGE_TERM_HEAVY_VEHICLE = 25;

    public const int MAXIMUM_AGE_TERM_INDUSTRIAL_ASSETS = 20;

    public const int MAXIMUM_AGE_TERM_MOTOR_VEHICLE_INDUSTRIAL_SUB_ASSETS = 15;

    public const int MAXIMUM_AGE_TERM_SOLAR_EQUIPMENT = 7;

    public const int MAXIMUM_AGE_TERM_SPECIALISED_OTHER_EQUIPMENTS = 5;

    public const float MAX_BALLOON_PERCENTAGE = 30;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 0;

    public const float NAF_NON_PROPERTY_OWNER = 250_000.0;

    public const float NAF_TIER_3_AND_4_PROPERTY_OWNER = 500_000;

    public const float NAF_TIER_1_AND_TIER_2_PROPERTY_OWNER = 1_000_000;

    public const int PAYMENT_TERMS = 1;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE = 790;

    public const float PROMO_RATE = 6.89;

    public const float RATE_LOADINGS_ABN_GST_AGE = 2.0;

    public const float RATE_LOADINGS_DIRECTOR_SCORE = 2.0;

    public const float RATE_LOADINGS_NON_PROPERTY = 1.25;

    public const float RATE_LOADINGS_PRIVATE_SALE = 1.0;

    public const float RATE_LOADINGS_TIER_1_AND_2 = 3.0;

    public const float RATE_LOADINGS_TIER_1_AND_2_UNDER_10 = 0;

    public const float RATE_LOADINGS_TIER_1_AND_2_UNDER_15 = 1.75;
}
