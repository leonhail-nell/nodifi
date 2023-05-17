<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MaritalStatus;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum MaritalStatusName: string implements HasLabel
{
    use Labellable;

    case Single = 'Single';

    case Married = 'Married';

    case DeFacto = 'DeFacto';

    case Separated = 'Separated';

    case Divorced = 'Divorced';

    case Widowed = 'Widowed';
}
