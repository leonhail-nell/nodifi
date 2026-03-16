<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial;

interface Definitions
{
    public const int ASSET_CREDIT_SCORE_LOW = 500;

    public const int ASSET_CREDIT_SCORE_HIGH = 700;

    /** @var array<string, float> */
    public const array BROKERAGE_LOADING_TABLE = [
        '0.00' => 0.0,
        '0.50' => 0.0,
        '1.00' => 0.0,
        '1.50' => 0.0,
        '2.00' => 0.0,
        '2.50' => 0.0,
        '3.00' => 0.0,
        '3.50' => 0.0,
        '4.00' => 0.0,
        '4.50' => 0.0,
        '5.00' => 0.0,
    ];

    public const float DEPOSIT_PERCENTAGE = -100;

    public const int GST_CREDIT_SCORE_LOW = 500;

    public const int GST_CREDIT_SCORE_HIGH = 700;

    public const float LENDER_FEE = 495.0;

    public const float MONTHLY_ACCOUNT_FEE = 0.0;

    public const float MINIMUM_BROKER_FEE = 0.0;

    public const float MAXIMUM_ALLOWABLE_LTV = 120.0;

    public const float MAXIMUM_BROKER_FEE = 990.0;

    public const int MAXIMUM_AGE_AT_END_OF_TERM_NON_TERTIARY = 20;

    public const int MAXIMUM_AGE_AT_END_OF_TERM_TERTIARY = 5;

    public const float MAXIMUM_BROKERAGE_PERCENTAGE = 5.0;

    public const int MAXIMUM_TERM = 60;

    public const int PAYMENT_TERMS = 1;

    public const float PPSR_FEE = 0.0;

    public const float PRIVATE_SALE_FEE = 695.0;

    public const float RATE_LOADING_ASSET_10_TO_15_YEARS = 1.50;

    public const float RATE_LOADING_ASSET_OVER_15_YEARS = 2.50;

    public const float RATE_LOADING_GST_UNDER_2_YEARS = 2.0;

    public const float RATE_LOADING_NAF = 2.0;

    public const float RATE_LOADING_PRIVATE_SALE = 0.50;

    public const float RATE_LOADING_REFINANCE = 1.0;

    public const float RISK_FEE = 0.0;

    public const int FULL_DOC_RULE_MAXIMUM_LOAN_AMOUNT = 2_000_000;
}
