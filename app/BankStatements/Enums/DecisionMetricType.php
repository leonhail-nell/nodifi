<?php

declare(strict_types=1);

namespace App\BankStatements\Enums;

use App\Enums\Concerns\TriesFromNull;

enum DecisionMetricType: string
{
    use TriesFromNull;

    case Money = 'money';

    case Percentage = 'percentage';

    case String = 'string';

    case Integer = 'integer';

    case Data = 'data';

    case Unknown = 'unknown';
}
