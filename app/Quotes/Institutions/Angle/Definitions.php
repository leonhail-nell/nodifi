<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Angle;

interface Definitions
{
    public const float LENDER_ESTABLISHMENT_FEE = 649;

    public const float MAXIMUM_BROKER_FEE = 1_400;

    public const float MAX_LEND_ASSET_DEFAULT = 2_000_000;

    public const float MAX_LEND_ASSET_SELF_DEC = 400_000;

    public const float MAX_LEND_ASSET_SELF_DEC_TERTIARY = 50_000;

    public const float MAX_LEND_ASSET_SELF_DEC_MOTOR_VEHICLE = 200_000;

    public const float MAX_LEND_ASSET_LITE_DOC = 500_000;

    public const float MAX_LEND_ASSET_LITE_DOC_MOTOR_VEHICLE_TERTIARY = 250_000;

    public const float MAX_LEND_ABN_STANDARD = 2_000_000;

    public const float MAX_LEND_ABN_LOW = 250_000;

    public const float MAX_LEND_ABN_HIGH = 400_000;

    public const float MAX_LEND_CREDIT_SCORE_DEFAULT = 150_000;

    public const float MAX_LEND_CREDIT_SCORE_OVER_550 = 250_000;

    public const float MAX_LEND_CREDIT_SCORE_OVER_650 = 2_000_000;

    public const float MAX_LEND_PROPERTY_OWNER_DEFAULT = 2_000_000;

    public const float MAX_LEND_NON_PROPERTY_OWNER_SELF_DEC = 100_000;

    public const float MAX_LEND_PROPERTY_OWNER_SELF_DEC = 400_000;

    public const int MAX_AGE_EOT_LOW = 10;

    public const int MAX_AGE_EOT_MEDIUM = 15;

    public const int MAX_AGE_EOT_HIGH = 20;

    public const int MAX_AGE_EOT_VERY_HIGH = 25;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 4.95;

    public const float PPSR = 0;

    public const float PRIVATE_SALE_FEE = 649;

    public const float RATE_DISCOUNT = -.5;

    public const float RATE_LOADING_PRIME_MOVER = 1;

    public const float RISK_FEE = 0.0;
}
