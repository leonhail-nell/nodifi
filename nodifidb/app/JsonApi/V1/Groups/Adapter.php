<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Group;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'groups';

    // overwrote this because of custom process
    protected function filter($query, Collection $filters)
    {
        $resources = new Resources();
        $query = $resources->groupedResult($query, new Group());

        parent::filter($query, $filters);
    }

    protected function creating(Group $group)
    {
        $user = (config('app.env') == 'production') ? Auth::user() : Resources::getModel('users')::first();

        $group->createdBy()->associate($user);
    }

    protected function users()
    {
        return $this->hasMany();
    }

    protected function applications()
    {
        return $this->hasMany();
    }

    protected function createdBy()
    {
        return $this->hasOne();
    }

    protected function organisation()
    {
        return $this->belongsTo();
    }

    protected function themes()
    {
        return $this->hasMany();
    }

    protected function activeTheme()
    {
        return $this->hasOne();
    }
}
