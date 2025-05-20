<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Liberty;

interface Definitions
{
    /** @var array<string, float> */
    public const array EQUALISATION_FEE = [
        'A' => 2.00,
        'B+' => 3.00,
        'B' => 9.00,
        'C' => 10.00,
    ];

    public const float COMMERCIAL_LENDER_FEE = 395;

    public const float CONSUMER_LENDER_FEE = 595;

    public const float MAX_ALLOWABLE_LTV = 150;

    public const float MAXIMUM_BROKER_FEE = 1950;

    public const float PPSR = 10.2;
}
