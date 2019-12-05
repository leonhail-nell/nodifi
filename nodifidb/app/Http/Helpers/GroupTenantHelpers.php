<?php

namespace App\Http\Helpers;

use App\Models\Application\Group;
use App\Models\Application\Role;
use App\Models\Application\User;
use http\Env\Request;

class GroupTenantHelpers
{

    private $group;

    public function __construct()
    {
        $url    = request()->url();
        $groups = Group::all();

        foreach ($groups as $g) {
            if (strpos($url, '/' . strtolower($g->slug) . '/') !== false) {
                $this->group = $g;
            }
        }

        dd($this->guestUser());
    }

    public function getGroup()
    {
        return $this->group;
    }

    public function guestUser()
    {
        $g = $this->group;
        $users = User::where('role_id', Role::where('name', 'guest')->first()->id)
            ->with(['groups' => function ($q) use ($g) {
                $q->where('id', $g->id);
            }])
            ->get();
        dd($users);
        return $users->groups()->where('id', $this->group->id)->first();
    }
}
