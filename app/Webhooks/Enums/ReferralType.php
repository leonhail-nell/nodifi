<?php

declare(strict_types=1);

namespace App\Webhooks\Enums;

enum ReferralType: string
{
    case Created = 'created';

    case Updated = 'updated';
}
