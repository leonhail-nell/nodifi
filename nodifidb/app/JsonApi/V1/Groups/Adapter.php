<?php

namespace App\JsonApi\V1\Groups;

use App\Events\Group\Created;
use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Group;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'groups';

    // note: groups CANNOT be created via api
    // protected function creating(Group $group)
    // {
    //     $user = (config('app.env') == 'testing') ? Resources::getModel('users')::first() : Auth::user();

    //     $group->creator()->associate($user);

    //     $group->save();
    // }

    protected function created($group) {
        event(new Created($group, null));
    }

    protected function users()
    {
        return $this->hasMany();
    }

    protected function applications()
    {
        return $this->hasMany();
    }

    // protected function creator()
    // {
    //     return $this->hasOne();
    // }

    protected function themes()
    {
        return $this->hasMany();
    }

    protected function activeTheme()
    {
        return $this->belongsTo();
    }

    protected function organisation()
    {
        return $this->belongsTo();
    }

    protected function eventLogs()
    {
        return $this->hasMany();
    }
}
