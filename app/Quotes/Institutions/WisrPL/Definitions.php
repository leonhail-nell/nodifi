<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\WisrPL;

interface Definitions
{
    public const float MAXIMUM_BROKER_FEE_DEFAULT = 990;

    public const float MAXIMUM_BROKER_FEE_UNDER_20K = 2_000;

    public const float MAXIMUM_BROKER_FEE_UNDER_50K = 2_500;

    public const float MINIMUM_BROKER_FEE = 0;

    public const float MONTHLY_ACCOUNT_FEE = 0;

    public const float PPSR = 0;

    public const float RISK_FEE = 0;
}
