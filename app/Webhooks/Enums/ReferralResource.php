<?php

declare(strict_types=1);

namespace App\Webhooks\Enums;

enum ReferralResource: string
{
    case Referral = 'referral';

    case Note = 'note';

    case FinancialLog = 'financial_log';
}
