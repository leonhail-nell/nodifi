<?php

declare(strict_types=1);

namespace App\Enums\MyCRM;

enum RequestHeader: string
{
    case MyCrmOrgIdentifier = 'MyCrm-Org-Id';

    case MyCrmUserIdentifier = 'MyCrm-User-Id';

    case NodifiApplicationType = 'Nodifi-Application-Type';

    case OnBehalfOfUser = 'X-On-Behalf-Of-User-Id';
}
