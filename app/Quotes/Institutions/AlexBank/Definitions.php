<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AlexBank;

interface Definitions
{
    public const float GREEN_VEHICLE_DISCOUNT = -1.0;

    public const float LENDER_FEE = 295.0;

    public const float MAX_ALLOWABLE_LTV = 120.0;

    public const float MAX_ALLOWABLE_RESIDUAL = 0.0;

    public const float MONTHLY_ACCOUNT_FEE = 0.0;

    public const float PPSR = 0.0;

    public const float PROPERTY_OWNER_DISCOUNT = -0.5;

    public const float RISK_FEE = 0.0;

    public const float MAXIMUM_LOAN_SIZE_DEFAULT = 100_000.0;

    public const float MAXIMUM_LOAN_SIZE_NON_PROPERTY_OWNER = 50_000.0;
}
