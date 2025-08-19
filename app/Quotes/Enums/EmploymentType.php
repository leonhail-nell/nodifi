<?php

declare(strict_types=1);

namespace App\Quotes\Enums;

use App\Enums\Concerns\TriesFromNull;

enum EmploymentType: string
{
    use TriesFromNull;

    case FullTime = 'Full-Time';

    case PartTime = 'Part-Time';

    case Casual = 'Casual';

    case SelfEmployedSoleTrader = 'Self Employed - Sole Trader';

    case SelfEmployedCompany = 'Self Employed - Company';
}
