<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\FamAdapter;
use App\Nodifi\Service;
use App\Nodifi\Services\EquifaxService;
use CloudCreativity\LaravelJsonApi\Eloquent\BelongsTo;

class Adapter extends FamAdapter
{
    protected $resourceType = 'people';

    public function kind(): BelongsTo
    {
        return $this->belongsTo();
    }

    protected function updated($person)
    {
        parent::updated($person);

        Service::runMany([
            'equifax@getCreditScore' => new EquifaxService($person),
        ]);
    }

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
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

    protected function occupancies()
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
    // protected function parentBusinesses()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('parentBusinesses')
    //     );
    // }

    // protected function parentLoans()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('parentLoans')
    //     );
    // }

    protected function parentParts()
    {
        return $this->hasMany();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
