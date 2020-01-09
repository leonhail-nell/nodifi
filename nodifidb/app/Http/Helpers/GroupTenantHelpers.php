<?php

namespace App\Http\Helpers;

use App\Models\Application\Group;
use App\Role;
use App\User;
use http\Env\Request;

class GroupTenantHelpers
{

    private $group = null;

    public function __construct()
    {
        $url    = request()->url();
        $groups = Group::all();

        foreach ($groups as $g) {
            if (strpos($url, '/' . strtolower($g->slug) . '/') !== false) {
                $this->group = $g;
            }
        }
    }

    public function getGroup()
    {
        return $this->group;
    }

    public function guestUser()
    {
        $g = $this->group;
        $user = User::where('role_id', Role::where('name', 'guest')->first()->id)
            ->with(['groups' => function ($q) use ($g) {
                $q->where('id', $g->id);
            }])
            ->first();

        if($user) {
            return $user;
        }

        return false;
    }
}
