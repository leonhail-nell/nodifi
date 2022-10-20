<?php

namespace App\JsonApi\V1\UserSettings;

use App\JsonApi\V1\BaseAdapter;
use Illuminate\Support\Facades\Log;


class Adapter extends BaseAdapter
{
    protected $resourceType = 'user-settings';

    // RELATIONSHIPS

    protected function owner()
    {
        return $this->belongsTo();
    }

    protected function updated($resource)
    {
        event(new \App\Events\UserSetting\Updated($resource));
    }

}
