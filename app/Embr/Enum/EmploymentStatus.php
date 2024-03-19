<?php

declare(strict_types=1);

namespace App\Embr\Enum;

enum EmploymentStatus: string
{
    case FullTime = 'Full Time';

    case PartTime = 'Part Time';

    case SelfEmployed = 'Self Employed';

    case Casual = 'Casual';

    case Unemployed = 'Unemployed';
}
