<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AMMF\Enums;

enum Criteria: string
{
    case Standard = 'Standard';

    case Limited = 'Limited';

    case Prime = 'Prime';

    case PrimePlus = 'Prime Plus';
}
