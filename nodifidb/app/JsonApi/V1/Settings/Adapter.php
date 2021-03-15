<?php

namespace App\JsonApi\V1\Settings;

use App\JsonApi\V1\BaseAdapter;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'settings';

    protected function block() {
        return $this->belongsTo();
    }

    protected function owner() {
        return $this->belongsTo();
    }
}
