<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum EntityType: string
{
    case Company = 'Company';

    case Partnership = 'Partnership';

    case Trust = 'Trust';
}
