<?php

namespace App\JsonApi\V1\Commitments;

use App\Events\Commitment\Created;
use App\JsonApi\V1\FamAdapter;
use App\Models\Application\Commitment;

class Adapter extends FamAdapter
{
    protected $resourceType = 'commitments';

    // RELATIONSHIPS

    protected function created($commitment)
    {
        parent::created($commitment);

        event(new Created($commitment));
    }

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function terms()
    {
        return $this->hasMany();
    }

    protected function committedPeople()
    {
        return $this->morphMany(
            $this->hasMany('committedPeople')
        );
    }

    protected function committedBusinesses()
    {
        return $this->morphMany(
            $this->hasMany('committedBusinesses')
        );
    }

    protected function committedUsers()
    {
        return $this->morphMany(
            $this->hasMany('committedUsers')
        );
    }

    protected function committer()
    {
        return $this->belongsTo();
    }
}
