<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Metro;

interface Definitions
{
    public const float MAX_ALLOWABLE_LTV = 110;

    public const float MINIMUM_LENDER_FEE = 275;

    public const float MAXIMUM_LENDER_FEE = 450;

    public const float MONTHLY_ACCOUNT_FEE = 0;

    public const float PPSR = 0;

    public const float RISK_FEE = 0.0;

    public const float PRIVATE_SALE_FEE = 100;

    public const float RATE_DISCOUNT_ELECTRIC_VEHICLE = -1.0;

    public const float RATE_DISCOUNT_SOLAR_EQUIPMENT = -1.0;

    public const float RATE_LOADING_ASSET_OLDER_5_AT_BEGINNING_OF_TERM = 0.75;

    public const float RATE_LOADING_ASSET_OLDER_10_AT_END_OF_TERM = 0.75;

    public const float RATE_LOADING_NON_PROPERTY_OWNER = 1.0;

    public const float RATE_LOADING_OTHER_EQUIPMENT = 2.0;

    public const float RATE_LOADING_PRIVATE_SALE_REFINANCE = 0.25;

    public const float RATE_LOADING_SALE_HIRE_BACK = 0.75;
}
