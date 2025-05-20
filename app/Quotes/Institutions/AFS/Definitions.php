<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AFS;

interface Definitions
{
    public const float APPLICABLE_COMISSION_SCALE = 1.0;

    public const float CREDIT_SEARCH_FEE = 7.75;

    public const float ESTABLISHMENT_FEE = 495.0;

    public const int MAX_AGE_AT_EOT = 15;

    public const float MAX_ALLOWABLE_LTV_ASSET_ONLY = 1.8;

    public const float MAX_ALLOWABLE_LTV_NAF = 1.8;

    public const float MINIMUM_BROKER_FEE = 0.0;

    public const float MONTHLY_ACCOUNT_FEE = 15.0;

    public const float PPSR = 9.85;

    public const float RATE_LOADINGS = 0.0;

    public const float REQUESTED_BROKER_FEE = 2500.0;

    public const float REQUESTED_WRITING_RATE = 0.15;
}
