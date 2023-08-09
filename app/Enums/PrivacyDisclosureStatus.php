<?php

declare(strict_types=1);

namespace App\Enums;

enum PrivacyDisclosureStatus
{
    case Current;

    case Expired;

    case Void;
}
