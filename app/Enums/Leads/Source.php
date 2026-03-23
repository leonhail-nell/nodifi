<?php

declare(strict_types=1);

namespace App\Enums\Leads;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Source: string
{
    case ClonedDeal = 'Cloned Deal';

    case ExternalLoan = 'External Loan';

    case NotRecorded = 'Not Recorded';

    case Other = 'Other';

    case PaidEmailCampaign = 'Paid - Email Campaign';

    case PaidFacebook = 'Paid - Facebook';

    case PaidGoogle = 'Paid - Google';

    case PaidNodifiCX = 'Paid - NodifiCX';

    case PaidLmgaf = 'Paid - LMGAF';

    case PaidOther = 'Paid - Other';

    case Purchased = 'Purchased';

    case ReferralAssetFinanceExchange = 'Referral - Asset Finance Exchange';

    case ReferralEmployee = 'Referral - Employee';

    case ReferralPrivateIntroducer = 'Referral - Private Introducer';

    case ReferralWordOfMouth = 'Referral - Word of Mouth';

    case RepeatClientAssetFinanceExchange = 'Repeat Client - Asset Finance Exchange';

    case RepeatClientEmailCampaign = 'Repeat Client - Email Campaign';

    case RepeatClientSmsCampaign = 'Repeat Client - SMS Campaign';

    case RepeatClientReactive = 'Repeat Client - Reactive';

    case WebformContact = 'Webform - Contact';

    case WebformNodifiCX = 'Webform - NodifiCX';
}
