<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\BaseAdapter;
use App\Events\Commitment\Created;
use App\Models\Application\Commitment;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'commitments';

    // RELATIONSHIPS

    protected function created(Commitment $commitment)
    {
        event(new Created($commitment, []));
    }

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function terms()
    {
        return $this->hasMany();
    }

    protected function users()
    {
        return $this->morphMany(
            $this->hasMany('users')
        );
    }

    protected function businesses()
    {
        return $this->morphMany(
            $this->hasMany('businesses')
        );
    }

    protected function people()
    {
        return $this->morphMany(
            $this->hasMany('people')
        );
    }

    protected function committeds()
    {
        return $this->morphMany(
            $this->hasMany('users'),
            $this->hasMany('businesses'),
            $this->hasMany('people')
        );
    }

    protected function committer()
    {
        return $this->belongsTo();
    }
}
