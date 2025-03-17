<?php

declare(strict_types=1);

namespace App\Enums;

enum BrokerAcknowledgementStatus
{
    case Current;

    case Expired;

    case Void;
}
