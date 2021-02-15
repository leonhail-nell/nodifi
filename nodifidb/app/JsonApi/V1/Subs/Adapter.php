<?php

namespace App\JsonApi\V1\Subs;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'subs';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
