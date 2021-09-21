<?php

namespace App\JsonApi\V1\Organisations;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'organisations';

    protected function themes()
    {
        return $this->hasMany();
    }

    protected function users()
    {
        return $this->hasMany();
    }

    protected function userSetting()
    {
        return $this->hasOne();
    }

    protected function groups()
    {
        return $this->hasMany();
    }
}
