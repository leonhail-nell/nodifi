<?php

declare(strict_types=1);

namespace App\Enums;

use ArchTech\Enums\Options;

enum Crm: string
{
    use Options;

    case MyCRM = 'mycrm';

    case NodifiCRM = 'nodificrm';

    case PSP = 'psp';
}
