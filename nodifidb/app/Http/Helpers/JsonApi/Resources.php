<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\GroupTenantHelpers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;

class Resources
{
    protected $group;

    public function __construct()
    {
        $gt = new GroupTenantHelpers();
        $this->group = $gt->getGroup();
    }

    public function groupedResult($query, $model)
    {
        if($this->group instanceof Group) {
            $query = $this->query($query, $model, $this->group);
        }

        return $query;
    }

    private function query($query, $model, $group)
    {
        if($model instanceof Application)
            $query = $query->where('group_id', $group->id);
        elseif($model instanceof User)
            $query = $query->whereHas('groups', function($q) use ($group) { $q->where('group_id', $group->id); });

        return $query;
    }
}