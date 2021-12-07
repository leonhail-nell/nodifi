<?php

namespace App\JsonApi\V1\TermGroups;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'term-groups';

    protected function terms()
    {
        return $this->hasMany();
    }

}
