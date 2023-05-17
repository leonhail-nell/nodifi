<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum EntitySubType: string implements HasLabel
{
    use Labellable;

    case State = 'State';

    case Local = 'Local';

    case Federal = 'Federal';

    case Charity = 'Charity';

    case Church = 'Church';

    case Clubs = 'Clubs';

    case PrivateSchool = 'Private School';

    case PublicSchool = 'Public School';

    case University = 'University';

    case Other = 'Other';
}
