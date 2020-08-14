<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'flow-statuses';

    protected function application() {
        return $this->belongsTo();
    }

    protected function flow() {
        return $this->belongsTo();
    }

    protected function stepStatuses() {
        return $this->hasMany();
    }
}
