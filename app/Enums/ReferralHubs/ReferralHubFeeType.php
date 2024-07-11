<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

enum ReferralHubFeeType: string
{
    case FlatFee = 'flat-fee';

    case Percentage = 'percentage';
}
