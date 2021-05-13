<?php

namespace App\JsonApi\V1\Mappings;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAdapter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'mappings';
    
    // RELATIONSHIPS

    protected function software()
    {
        return $this->belongsTo();
    }
    
    protected function mappingResults()
    {
        return $this->hasMany();
    }
}
