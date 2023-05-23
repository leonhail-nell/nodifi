<?php

declare(strict_types=1);

namespace Tests\Unit\Enum\Lender;

enum BackedFrequency: string
{
    case Weekly = 'Weekly';

    case Fortnightly = 'Fortnightly';

    case Monthly = 'Monthly';
}
