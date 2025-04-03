<?php

declare(strict_types=1);

namespace App\Enums\ClientApi;

enum Scope: string
{
    case LoanOptionsIntegration = 'api.integration.loanoptions';

    case ReadTeamMembers = 'groups:team-members.read';

    case SubmitLeads = 'leads.submit';

    case SubmitReferral = 'referral.submit';
}
