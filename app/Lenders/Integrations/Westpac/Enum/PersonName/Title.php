<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\PersonName;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Title: string implements HasLabel
{
    use Labellable;

    case Mr = 'Mr';

    case Mrs = 'Mrs';

    case Miss = 'Miss';

    case Ms = 'Ms';

    case Dr = 'Dr';

    case Prof = 'Prof';

    case Rev = 'Rev';
}
