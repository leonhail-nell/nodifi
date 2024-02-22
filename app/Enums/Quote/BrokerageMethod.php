<?php

declare(strict_types=1);

namespace App\Enums\Quote;

enum BrokerageMethod: string
{
    case Percentage = '%';

    case Dollar = '$';

    case PreferredRate = 'preferredRate';
}
