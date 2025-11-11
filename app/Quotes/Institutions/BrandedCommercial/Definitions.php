<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial;

interface Definitions
{
    public const int APPLICABLE_COMMISSION_SCALE = 100;

    public const float DEPOSIT_PERCENTAGE = -100;

    public const float LENDER_ESTABLISHMENT = 550.0;

    public const float MAXIMUM_BROKER_FEE = 1_650.0;

    public const int MAXIMUM_AGE_AT_EOT = 18;

    public const int MAXIMUM_ALLOWABLE_LTV = 120;

    public const float MAXIMUM_LOAN_SIZE_ABN = 400_000.0;

    public const float MAXIMUM_LOAN_SIZE_LITE_DOCUMENTATION = 100_000.0;

    public const float MAXIMUM_LOAN_SIZE_NO_ABN = 100_000.0;

    public const float MAXIMUM_LOAN_SIZE_NO_DOCUMENTATION = 150_000.0;

    public const float MAXIMUM_LOAN_SIZE_NON_PRIVATE_SALE = 400_000.0;

    public const float MAXIMUM_LOAN_SIZE_NON_PROPERTY_OWNER = 250_000.0;

    public const float MAXIMUM_LOAN_SIZE_PLUS_PRODUCT = 100_000.0;

    public const float MAXIMUM_LOAN_SIZE_PRIME_PRODUCT = 400_000.0;

    public const float MAXIMUM_LOAN_SIZE_PRIVATE_SALE = 100_000.0;

    public const float MAXIMUM_LOAN_SIZE_PROPERTY_OWNER = 400_000.0;

    public const float MINIMUM_BROKER_FEE = 0.0;

    public const float MONTHLY_ACCOUNT_FEE = 8.0;

    public const int OVERS_RATE = 75;

    public const float PPSR_FEE = 6.0;

    public const float RISK_FEE = 0;

    public const float PRIVATE_SALE_LOADING = 0.5;

    public const float NON_PROPERTY_OWNER_LOADING = 1.85;

    public const int RATE_PERCENTAGE = 6;
}
