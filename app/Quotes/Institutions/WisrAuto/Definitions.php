<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\WisrAuto;

interface Definitions
{
    const DEFAULT_DISCOUNT_RATE = 2.0;

    const LENDER_FEE = 525;

    const MAX_ALLOWABLE_RESIDUAL = 0;

    const MAX_BROKERAGE_PERCENTAGE = 0.05;

    const MINIMUM_BROKER_FEE = 0;

    const MONTHLY_ACCOUNT_FEE = 10;

    const NON_ASSET_BROKER_DISCOUNT_RATE = 1.0;

    const NON_ASSET_BROKER_DISCOUNT_RATE_DEFAULT = 0.25;

    const NON_ASSET_BROKER_DISCOUNT_RATE_MAX = 2.0;

    const NON_ASSET_BROKER_DISCOUNT_RATE_VERY_HIGH = 1.75;

    const NON_ASSET_BROKER_DISCOUNT_RATE_HIGH = 1.5;

    const NON_ASSET_BROKER_DISCOUNT_RATE_MEDIUM_HIGH = 1.25;

    const NON_ASSET_BROKER_DISCOUNT_RATE_STANDARD = 1.0;

    const NON_ASSET_BROKER_DISCOUNT_RATE_LOW = 0.75;

    const NON_ASSET_BROKER_DISCOUNT_RATE_MIN = 0.5;

    const PPSR = 10.00;

    public const float RISK_FEE = 0.0;

    public const float MAXIMUM_BROKER_FEE_DEFAULT = 990;

    public const float MAXIMUM_BROKER_FEE_UNDER_20K = 2_000;

    public const float MAXIMUM_BROKER_FEE_UNDER_50K = 2_500;

    public const float MAXIMUM_LTV_LESS_THAN_640_CREDIT_SCORE = 150.0;

    public const float MAXIMUM_LTV_MORE_THAN_640_CREDIT_SCORE = 180.0;

    public const float MAXIMUM_LTV_LESS_THAN_12_AGE_ASSET = 180.0;

    public const float MAXIMUM_LTV_LESS_THAN_15_AGE_ASSET = 130.0;

    public const float MAXIMUM_LTV_AGE_ASSET_DEFAULT = 120.0;

    public const float MAXIMUM_LTV_MORE_THAN_80000_LOAN_AMOUNT = 130.0;

    public const float MAXIMUM_LTV_LOAN_AMOUNT_DEFAULT = 180.0;

    public const float MAXIMUM_LTV_MOTORBIKE = 130.0;

    public const float MAXIMUM_LTV_NON_MOTORBIKE = 180.0;

    public const float MAXIMUM_LEND_NON_MOTORBIKE_DEFAULT = 35_000;

    public const float MAXIMUM_LEND_CLIENT_AGE_LESS_THAN_26 = 35_000;

    public const float MAXIMUM_LEND_MORE_THAN_640_CREDIT_SCORE = 150_000;

    public const float MAXIMUM_LEND_LESS_THAN_449_CREDIT_SCORE = 80_000;

    public const float MAXIMUM_LEND_BOARDER_LIVING_AT_HOME = 30_000;

    public const float MAXIMUM_LEND_LESS_THAN_450_CREDIT_SCORE = 35_000;

    public const float MAXIMUM_LEND_HOMEOWNER = 65_000;

    public const float MAXIMUM_LEND_RENTER = 50_000;

    public const float RATE_DISCOUNT_ELECTRIC_VEHICLE = -0.5;

    public const float RATE_LOADING_SEVEN_YEAR_TERM = 0.0;

    public const float RATE_DISCOUNT_CARAVAN = -0.5;

    public const float RATE_LOADING_MOTORBIKE = 1.0;
}
