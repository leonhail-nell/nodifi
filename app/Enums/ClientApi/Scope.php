<?php

declare(strict_types=1);

namespace App\Enums\ClientApi;

enum Scope: string
{
    case LoanOptionsIntegration = 'api.integration.loanoptions';

    case Lixi = 'lixi.submit';

    case CreateCreditGuideAndQuote = 'documents.credit-guide.create';

    case CreatePrivacyDisclosure = 'documents.privacy-disclosure.create';

    case ReadTeamMembers = 'groups:team-members.read';

    case SubmitLeads = 'leads.submit';

    case SubmitReferral = 'referral.submit';

    case WebhookSubscription = 'webhooks';
}
