<?php

namespace App\JsonApi\V1\Applications;

use App\Events\Application\Created;
use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Services\AppTemplateService;
use Illuminate\Support\Facades\Auth;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'applications';

    protected function creating($application, ResourceObject $resource)
    {
        $this->attachOwner($application);
    }

    protected function created(Application $application)
    {
        $this->attachUser($application);
        $appTemplateService = new AppTemplateService($application);
        $appTemplateService->run();

        event(new Created($application, []));
    }

    // We will not use template generation for update for now
    protected function updated(Application $application)
    {
        // $appTemplateService = new AppTemplateService($application);
        // $appTemplateService->run();
    }

    private function attachOwner($application)
    {
        $user = (config('app.env') == 'testing') ? Resources::getModel('users')::first() : Auth::user(); // phpunit tests omi

        if ($user) {
        	$application->owner()->associate($user);
        }
    }

    private function attachUser($application)
    {
        $user = (config('app.env') == 'testing') ? Resources::getModel('users')::first() : Auth::user();

        if ($user) {
        	$application->users()->save($user);
        }
    }

    // Relationships --------------------------------------------------------------

    protected function owner()
    {
        //return $this->belongsTo('user');
        return $this->belongsTo();
    }

    protected function users()
    {
        return $this->hasMany();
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

    protected function flowStatuses()
    {
        return $this->hasMany();
    }

    protected function stepStatuses()
    {
        return $this->HasManyThrough();
    }

    protected function sub()
    {
        return $this->hasOne();
    }

    protected function bid()
    {
        return $this->hasOne();
    }

    protected function bidLenders()
    {
        return $this->hasManyThrough();
    }

    protected function leads()
    {
        return $this->hasMany();
    }

    protected function calculation()
    {
        return $this->hasOne();
    }

    protected function mappingResults()
    {
        return $this->hasMany();
    }

    protected function quote()
    {
        return $this->hasOne();
    }

    protected function fileNotes()
    {
        return $this->hasMany();
    }
    
    protected function auxPeople()
    {
        return $this->hasMany();
    }
    
    protected function auxLoan()
    {
        return $this->hasMany();
    }
}
