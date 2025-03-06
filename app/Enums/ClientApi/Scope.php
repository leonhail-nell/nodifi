<?php

declare(strict_types=1);

namespace App\Enums\ClientApi;

enum Scope: string
{
    case ReadTeamMembers = 'groups:team-members.read';

    case SubmitLeads = 'leads.submit';

    case SubmitReferral = 'referral.submit';
}
