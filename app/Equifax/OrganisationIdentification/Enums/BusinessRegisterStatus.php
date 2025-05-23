<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Enums;

enum BusinessRegisterStatus: string
{
    case Active = 'ACT';

    case Cancelled = 'CAN';

    case Replaced = 'REP';
}
