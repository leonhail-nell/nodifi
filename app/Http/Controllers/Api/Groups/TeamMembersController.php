<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Groups;

use App\Data\Users\TeamMember;
use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\User;

class TeamMembersController extends Controller
{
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
