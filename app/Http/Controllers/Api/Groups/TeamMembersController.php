<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Groups;

use App\Data\Users\TeamMember;
use App\Enums\ClientApi\Scope;
use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\OpenApi\Attributes\Authentication;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\User;

class TeamMembersController extends Controller
{
    #[Operation('Get Broker Group Team Members')]
    #[Tag('Groups')]
    #[Authentication(scopes: [Scope::ReadTeamMembers->value])]
    #[Response(TeamMember::class)]
    public function __invoke(Group $group)
    {
        return TeamMember::collection(
            User::forGroup($group->id)
                ->whereHas('userSetting', function ($query) {
                    $query->where('show_on_website', 1);
                })
                ->get()
        );
    }
}
