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

    const PPSR = 10.00;

    public const float RISK_FEE = 0.0;
}
