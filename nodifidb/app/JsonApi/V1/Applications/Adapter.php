<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'applications';

    // overwrote filter function
    protected function filter($query, Collection $filters)
    {
        $resources = new Resources();
        $query = $resources->groupedResult($query, new Application());
        $this->filterWithScopes($query, $filters);
    }

    protected function user()
    {
        return $this->belongsTo('user');
    }

    protected function group()
    {
        return $this->belongsTo();
    }

    protected function assets()
    {
        return $this->hasMany();
    }

    protected function expenses()
    {
        return $this->hasMany();
    }

    protected function incomes()
    {
        return $this->hasMany();
    }

    protected function liabilities()
    {
        return $this->hasMany();
    }

    protected function loan()
    {
        return $this->hasOne();
    }

    protected function box()
    {
        return $this->hasOne();
    }

    protected function purchases()
    {
        return $this->hasMany();
    }

    protected function addresses()
    {
        return $this->hasMany();
    }

    protected function occupancies()
    {
        return $this->hasMany();
    }

    protected function people()
    {
        return $this->hasMany();
    }

    protected function businesses()
    {
        return $this->hasMany();
    }

    protected function references()
    {
        return $this->hasMany();
    }

    protected function parts()
    {
        return $this->hasMany();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
