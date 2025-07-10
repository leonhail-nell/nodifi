<?php

declare(strict_types=1);

namespace App\Enums\MyCRM\Engagement;

enum EntityPartyType: string
{
    case Company = 'Company';

    case Trust = 'Trust';

    case Partnership = 'Partnership';

    case Unknown = 'Unknown';
}
