<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum Gender: string
{
    case Female = 'Female';

    case Male = 'Male';

    case Undisclosed = 'Undisclosed';

    case Unknown = 'Unknown';
}
