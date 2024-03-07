<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

enum ReportType: string
{
    case ScoreSeeker = 'Score Seeker';

    case CommercialApply = 'Commercial Apply';

    case Apply = 'Apply';

    case PpsrSearch = 'PPSR Search';

    case CompanyExtract = 'Company Extract';
}
