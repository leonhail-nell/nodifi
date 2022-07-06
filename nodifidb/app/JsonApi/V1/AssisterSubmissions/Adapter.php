<?php

namespace App\JsonApi\V1\AssisterSubmissions;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'assister-submissions';

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function assister()
    {
        return $this->belongsTo();
    }

    // protected function validations()
    // {
    //     return $this->hasMany();
    // }
}
