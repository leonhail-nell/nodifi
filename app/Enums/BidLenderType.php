<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;

enum BidLenderType: string
{
    use TriesFromNull;

    case Primary = 'Primary';

    case Alternative = 'Alternative';
}
