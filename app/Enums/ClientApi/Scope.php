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

    public function description(): string
    {
        return match ($this) {
            self::LoanOptionsIntegration => 'Loan Options integration',
            self::Lixi => 'Submit LIXI applications',
            self::CreateCreditGuideAndQuote => 'Create credit guide and quote documents',
            self::CreatePrivacyDisclosure => 'Create privacy disclosure documents',
            self::ReadTeamMembers => 'Read team members',
            self::SubmitLeads => 'Submit leads',
            self::SubmitReferral => 'Submit referrals',
            self::WebhookSubscription => 'Manage webhook subscriptions',
        };
    }
}
