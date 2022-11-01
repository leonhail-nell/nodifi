<?php

namespace App\JsonApi\V1\Groups;

use App\Events\Group\Created;
use App\Events\Group\Deleted;
use App\Events\Group\Updated;
use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'groups';

    protected function created($record)
    {
        event(new Created($record));
    }

    protected function updated($record)
    {
        event(new Updated($record));
    }

    protected function deleted($record)
    {
        event(new Deleted($record));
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

    protected function children()
    {
        return $this->hasMany();
    }

    protected function parent()
    {
        return $this->belongsTo();
    }

    protected function eventLogs()
    {
        return $this->hasMany();
    }

    protected function emailThemes()
    {
        return $this->hasMany();
    }

    protected function activeEmailTheme()
    {
        return $this->belongsTo();
    }
}
