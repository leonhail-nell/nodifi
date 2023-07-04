<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Kyc;

enum LookupStatus: string
{
    case Pending = 'Pending';

    case InProgress = 'In Progress';

    case Complete = 'Complete';

    case Failed = 'Failed';

    case Expired = 'Expired';

    public function isFinal(): bool
    {
        return in_array($this, [
            self::Complete,
            self::Failed,
            self::Expired,
        ]);
    }
}
