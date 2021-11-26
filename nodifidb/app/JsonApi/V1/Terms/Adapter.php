<?php

namespace App\JsonApi\V1\Terms;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'terms';


    protected function termGroups() {
        return $this->belongsTo();
    }
    


}
