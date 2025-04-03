<?php

declare(strict_types=1);

namespace App\Enums;

enum RequestHeader: string
{
    case NodifiGroupId = 'Nodifi-Group-Id';

    case NodifiUserId = 'Nodifi-User-Id';

    case RequestId = 'X-Request-ID';
}
