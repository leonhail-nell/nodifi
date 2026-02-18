<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraConsumer;

interface Definitions
{
    public const int ACTUAL_RESIDUAL_AMOUNT = 0;

    public const float COMMISSION_INC_GST = 1.1;

    public const int COMPARISON_RATE = 3000;

    public const int DISCOUNT_PERCENTAGE = 25;

    public const int LENDER_FEE = 695;

    public const int MAX_ALLOWABLE_LTV = 170;

    public const int MAX_BROKERAGE = 4;

    public const int MAX_BROKER_FEE = 1990;

    public const int MIN_ALLOWABLE_LTV = 140;

    public const int MINIMUM_BORROWER_AGE = 18;

    public const int MINIMUM_NAF = 8500;

    public const int MINIMUM_TERM = 24;

    public const int MONTHLY_ACCOUNT_FEE = 15;

    public const int PAYMENT_TERMS = 0;

    public const int PPSR_FEE = 0;

    public const int RISK_FEE = 1995;
}
