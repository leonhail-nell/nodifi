<?php

declare(strict_types=1);

namespace App\Enums;

enum RequestHeader: string
{
    case MyCrmOnBehalfOfUser = 'X-On-Behalf-Of-User-Id';

    case MyCrmOrgIdentifier = 'MyCrm-Org-Id';

    case MyCrmUserIdentifier = 'MyCrm-User-Id';

    case NodifiApplicationType = 'Nodifi-Application-Type';

    case NodifiGroupId = 'Nodifi-Group-Id';

    case NodifiUserId = 'Nodifi-User-Id';

    case RequestId = 'X-Request-ID';
}
