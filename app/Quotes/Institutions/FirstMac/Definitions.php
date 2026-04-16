<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\FirstMac;

interface Definitions
{
    public const float COST_CAPITAL = 0.1;

    public const float ESTABLISHMENT_FEE = 499;

    public const float ELECTRIC_VEHICLE_DISCOUNT = -0.3;

    public const float MAXIMUM_BROKER_FEE_LOW = 1_210.0;

    public const float MAXIMUM_BROKER_FEE_STANDARD = 1_650.0;

    public const float MAXIMUM_BROKER_FEE_HIGH = 1_980.0;

    public const float MAX_ALLOWABLE_LTV = 1.3;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 8;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_ESTABLISHMENT_FEE = 599;

    public const float NON_HOMEOWNER_LOADING = 1.2;
}
