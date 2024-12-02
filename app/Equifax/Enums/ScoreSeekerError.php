<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

enum ScoreSeekerError: string
{
    case NoReportReturned = 'No Report Returned';

    case InvalidRequest = 'Invalid Request';

    case UnsupportedScorecard = 'Unsupported Scorecard';

    case BannedFile = 'Banned File';

    case Unauthorized = 'Unauthorized Request';
}
