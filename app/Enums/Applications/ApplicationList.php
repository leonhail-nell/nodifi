<?php

declare(strict_types=1);

namespace App\Enums\Applications;

enum ApplicationList: string
{
    case drafts = 'drafts';

    case submissions = 'submissions';

    case settled = 'settled';

    case lost = 'lost';

    case archived = 'archived';
}
