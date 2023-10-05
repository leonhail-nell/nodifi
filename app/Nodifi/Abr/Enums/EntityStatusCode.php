<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Enums;

enum EntityStatusCode: string
{
    case Active = 'Active';

    case Cancelled = 'Cancelled';

    case Registered = 'Registered';
}
