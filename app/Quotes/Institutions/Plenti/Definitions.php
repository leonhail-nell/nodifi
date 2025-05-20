<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Plenti;

interface Definitions
{
    public const float PPSR = 0;

    public const float MONTHLY_ACCOUNT_FEE = 9.9;

    /** @var array<string, float> */
    public const array RATE_LOADINGS = [
        '7 year term' => .50,
        'Caravan (non asset backed)' => .75,
        'MotorBike' => 1.0,
        'Asset Age at EOT over 15 years' => 2.0,
        'Electric Vehicle Disount' => -.50,
    ];
}
