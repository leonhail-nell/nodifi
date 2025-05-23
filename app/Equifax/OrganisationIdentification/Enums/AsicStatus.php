<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Enums;

use ArchTech\Enums\From;

enum AsicStatus: string
{
    use From;

    case APPR = 'Approved (trusts)';

    case ARCH = 'Business Names – Archived';

    case ASOS = 'Association Strike Off Status';

    case CNCL = 'Cancelled';

    case CONV = 'Converted (Trust)';

    case DISS = 'Dissolved by special act of parliament';

    case DIV3 = 'Organisation transferred registration via DIV3';

    case DMNT = 'Dormant';

    case DRGD = 'Deregistered';

    case EXAA = 'External Administration – Association';

    case EXAD = 'Under External Administration And/Or Controller Appointed';

    case NOAC = 'Not Active';

    case NRGD = 'Not Registered';

    case PEND = 'Pending - Schemes';

    case PROV = 'Provisional';

    case REGD = 'Registered';

    case REXP = 'Business Name Expired';

    case RMVD = 'Business Names – Removed';

    case SOFF = 'Strike-Off Action In Progress';

    case WDUP = 'Winding Up – Managed Investments Schemes';
}
