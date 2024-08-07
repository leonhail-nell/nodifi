<?php

declare(strict_types=1);

namespace App\Enums;

enum LeadSource: string
{
    case ClonedDeal = 'Cloned Deal';

    case Other = 'Other';

    case PaidEmailCampaign = 'Paid - Email Campaign';

    case PaidFacebook = 'Paid - Facebook';

    case PaidGoogle = 'Paid - Google';

    case PaidNodifiCX = 'Paid - NodifiCX';

    case PaidOther = 'Paid - Other';

    case Purchased = 'Purchased';

    case ReferralEmployee = 'Referral - Employee';

    case ReferralLMGIntroducer = 'Referral - LMG Introducer';

    case ReferralPrivateIntroducer = 'Referral - Private Introducer';

    case ReferralWordOfMouth = 'Referral - Word of Mouth';

    case RepeatClientEmailCampaign = 'Repeat Client - Email Campaign';

    case RepeatClientReactive = 'Repeat Client - Reactive';

    case WebformContact = 'Webform - Contact';

    case WebformNodifiCX = 'Webform - NodifiCX';

    case AssetFinanceExchange = 'Asset Finance Exchange';
}
