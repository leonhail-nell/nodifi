<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Enums;

enum OverviewType: string
{
    case Submitted = 'Submitted';

    case Active = 'Active';

    case Settled = 'Settled';
}
