<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum PartyType: string
{
    case Company = 'Company';

    case Trust = 'Trust';

    case Partnership = 'Partnership';

    case Unknown = 'Unknown';
}
