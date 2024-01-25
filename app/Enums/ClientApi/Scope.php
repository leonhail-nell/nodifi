<?php

declare(strict_types=1);

namespace App\Enums\ClientApi;

enum Scope: string
{
    case ReadTeamMembers = 'read:team-members';
}
