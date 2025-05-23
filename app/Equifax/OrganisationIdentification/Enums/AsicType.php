<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Enums;

use ArchTech\Enums\From;

enum AsicType: string
{
    use From;

    case APTY = 'Australian Proprietary Company';

    case APUB = 'Australian Public Company';

    case ASSN = 'Association';

    case BUSN = 'Business Name';

    case CHAR = 'Charity';

    case COMP = 'Community Purpose';

    case COOP = 'Co-Operative Society';

    case FNOS = 'Foreign Company (Overseas)';

    case LTDP = 'Limited Partnership';

    case MISM = 'Managed Investment Scheme';

    case NONC = 'Non Company';

    case NRET = 'Non Registered Entity (Nret)';

    case RACN = 'Registered Australian Body';

    case REBD = 'Religious Body';

    case RSVN = 'Name Reservation';

    case SOLS = 'Solicitor Corporation';

    case TRST = 'Trust';
}
