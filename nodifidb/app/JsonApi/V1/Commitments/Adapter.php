<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'commitments';

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function terms()
    {
        return $this->hasMany();
    }

    protected function committeds()
    {
        return $this->belongsTo();
    }

    protected function committer()
    {
        return $this->belongsTo();
    }
}
