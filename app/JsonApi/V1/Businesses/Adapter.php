<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\FamAdapter;
use CloudCreativity\LaravelJsonApi\Eloquent\BelongsTo;

class Adapter extends FamAdapter
{
    protected $resourceType = 'businesses';

    public function kind(): BelongsTo
    {
        return $this->belongsTo();
    }

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function addresses()
    {
        return $this->hasMany();
    }

    protected function incomes()
    {
        return $this->hasMany();
    }

    protected function assets()
    {
        return $this->hasMany();
    }

    protected function liabilities()
    {
        return $this->hasMany();
    }

    protected function expenses()
    {
        return $this->hasMany();
    }

    protected function commitments()
    {
        return $this->hasMany();
    }

    protected function flowStatuses()
    {
        return $this->hasMany();
    }

    // ! [FLEX1-569]
    // public function people()
    // {
    //     return $this->hasMany();
    // }

    // public function businesses()
    // {
    //     return $this->hasMany();
    // }

    // public function parentBusinesses()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('parentBusinesses')
    //     );
    // }

    // public function parentLoans()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('parentLoans')
    //     );
    // }

    protected function parentParts()
    {
        return $this->hasMany();
    }

    protected function childParts()
    {
        return $this->hasMany();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
