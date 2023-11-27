<?php

declare(strict_types=1);

namespace App\Calculators\Enum;

enum Type: string
{
    case Gross = 'Gross';

    case Net = 'Net';
}
