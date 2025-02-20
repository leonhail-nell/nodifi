<?php

declare(strict_types=1);

namespace App\Leads\Enum;

enum LeadSource: string
{
    case Other = 'Other';

    case PaidEmailCampaign = 'Paid - Email Campaign';

    case PaidFacebook = 'Paid - Facebook';

    case PaidGoogle = 'Paid - Google';

    case PaidOther = 'Paid - Other';

    case ReferralPrivateIntroducer = 'Referral - Private Introducer';

    case WebformContact = 'Webform - Contact';
}
