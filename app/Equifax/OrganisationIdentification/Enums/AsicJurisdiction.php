<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Enums;

enum AsicJurisdiction: string
{
    case ACT = 'Australian Capital Territory';

    case NSW = 'New South Wales';

    case VIC = 'Victoria';

    case QLD = 'Queensland';

    case SA = 'South Australia';

    case WA = 'Western Australia';

    case TAS = 'Tasmania';

    case NT = 'Northern Territory';

    case ASIC = 'ASIC';
}
