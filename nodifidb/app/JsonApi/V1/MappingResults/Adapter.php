<?php

namespace App\JsonApi\V1\MappingResults;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAdapter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'mapping-results';
    
    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }
    
    protected function mapping()
    {
        return $this->belongsTo();
    }
}
