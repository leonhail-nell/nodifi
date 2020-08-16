<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'parts';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function kind()
    {
        return $this->belongsTo();
    }

    protected function parent()
    {
        return $this->belongsTo();
    }

    protected function child()
    {
        return $this->belongsTo();
    }

    // protected function parentLoan()
    // {
    //     return $this->belongsTo();
    // }

    // protected function parentBusiness()
    // {
    //     return $this->belongsTo();
    // }

    // protected function childBusiness()
    // {
    //     return $this->belongsTo();
    // }

    // protected function childPerson()
    // {
    //     return $this->belongsTo();
    // }

    // protected function childReference()
    // {
    //     return $this->belongsTo();
    // }
}
