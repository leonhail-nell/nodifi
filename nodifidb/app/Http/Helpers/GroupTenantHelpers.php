<?php

namespace App\Http\Helpers;

use App\Models\Application\Group;
use http\Env\Request;

class GroupTenantHelpers
{

    private $group;

    public function __construct()
    {
        $url    = request()->url();
        $groups = Group::all();

        foreach ($groups as $g) {
            if (strpos($url, '/' . strtolower($g->slug)) . '/' !== false) {
                $this->group = $g;
            }
        }
    }

    public  function getGroup()
    {
        return $this->group;
    }
}
