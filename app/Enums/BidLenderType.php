<?php

declare(strict_types=1);

namespace App\Enums;

enum BidLenderType: string
{
    case Primary = 'Primary';

    case Alternative = 'Alternative';
}
