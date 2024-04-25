<?php

declare(strict_types=1);

namespace App\Calculators\Enums;

enum AggregationMethod: string
{
    case Automatic = 'automatic';

    case Manual = 'manual';
}
