<?php

namespace App\JsonApi\V1\Softwares;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAdapter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'softwares';
    
    // RELATIONSHIPS

    protected function mappings()
    {
        return $this->hasMany();
    }
}
