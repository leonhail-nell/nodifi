<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AutopayConsumer;

interface Definitions
{
    public const float DEPOSIT_PERCENTAGE = -100;

    public const float MAXIMUM_BROKER_FEE = 1490;

    public const float MAXIMUM_RATE = 2.0;

    public const float MAX_ALLOWABLE_LTV_UNDER_100K = 130;

    public const float MAX_ALLOWABLE_LTV_NON_PROPERTY_OWNER = 90;

    public const float MAX_BROKERAGE_PERCENTAGE_ASSET_BROKER = 5.0;

    public const float MAX_BROKERAGE_PERCENTAGE_MORTGAGE_BROKER = 2.0;

    public const float MAXIMUM_LENDING_AMOUNT_AGE_DEFAULT = 150_000;

    public const float MAXIMUM_LENDING_AMOUNT_AGE_UNDER_22 = 20_000;

    public const float MAXIMUM_LENDING_AMOUNT_AGE_UNDER_26 = 50_000;

    public const float MAXIMUM_LENDING_AMOUNT_NON_CASUAL = 150_000;

    public const float MAXIMUM_LENDING_AMOUNT_CASUAL_PROPERTY_OWNER = 100_000;

    public const float MAXIMUM_LENDING_AMOUNT_CASUAL_NON_PROPERTY_OWNER = 50_000;

    public const float MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_OVER_650 = 150_000;

    public const float MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_UNDER_650 = 50_000;

    public const float MAXIMUM_LENDING_AMOUNT_EMPLOYMENT_TERM_OVER_12 = 150_000;

    public const float MAXIMUM_LENDING_AMOUNT_EMPLOYMENT_TERM_UNDER_12 = 100_000;

    public const float MAXIMUM_LENDING_AMOUNT_PROPERTY_OWNER = 150_000;

    public const float MAXIMUM_LENDING_AMOUNT_NON_PROPERTY_OWNER = 100_000;

    public const float MAXIMUM_LENDING_AMOUNT_VEHICLE_AGE_UNDER_10 = 150_000;

    public const float MAXIMUM_LENDING_AMOUNT_VEHICLE_AGE_OVER_10 = 100_000;

    public const float MINIMUM_TERM = 36;

    public const float MONTHLY_ACCOUNT_FEE = 12.50;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float RATE_DISCOUNT_FULL_ELECTRIC = -0.5;

    public const float RATE_LOADING_CASUAL = 1.0;

    public const float RATE_LOADING_VEHICLE_AGE = 1.5;

    public const float RATE_LOADING_PRIVATE_SALE = 0.5;
}
