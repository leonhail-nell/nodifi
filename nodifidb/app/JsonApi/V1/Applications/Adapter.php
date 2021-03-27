<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Auth;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;

class Adapter extends BaseAdapter
{
    CONST TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    CONST TEMPLATE_PATH_LINUX 	= 'app/Http/Templates';

    protected $resourceType = 'applications';
    private $currentUsers;

    protected function creating($application, ResourceObject $resource)
    {
        $this->attachCreator($application);
    }

    protected function created(Application $application)
    {
        $this->attachUser($application);
        $this->makeTemplate($application);
    }

    protected function updating(Application $application, ResourceObject $resource)
    {
        $this->currentUsers = $application->users()->pluck('id')->toArray();
    }

    protected function updated(Application $application, ResourceObject $resource)
    {
        $users = Resources::getClass('users');
        $newUsers = $application->users()->pluck('id')->toArray();

        if ($newUsers = array_diff($newUsers, $this->currentUsers))
        {
            foreach($newUsers as $user)
            {
                $userEmail = $users::find($user)->email;
                // dd($userEmail);
                // todo: Trigger Email Event using user email here
            }

            // todo: OR store all new user emails in an array and just trigger a single email event
        }
    }

    private function attachCreator($application)
    {
        $user = (config('app.env') == 'testing') ? Resources::getModel('users')::first() : Auth::user(); // phpunit tests omi

        if ($user) {
        	$application->creator()->associate($user);
        }
    }

    private function attachUser($application)
    {
        $user = (config('app.env') == 'testing') ? Resources::getModel('users')::first() : Auth::user();

        if ($user) {
        	$application->users()->save($user);
        }
    }

    private function makeTemplate($application)
    {
        $template = config('app.template');

        if (!isset($template)) return;

        $template = str_replace('-', '', ucwords($template, '-'));
        $path = CommonHelpers::isWindows() ? SELF::TEMPLATE_PATH_WINDOWS : SELF::TEMPLATE_PATH_LINUX;
        $delimiter = CommonHelpers::isWindows() ? '\\' : '/';

        // absolute path is important so we can run this from processes initated from the browser
        $filename = base_path(). $delimiter . $path . $delimiter . "$template.php";

        $build = require $filename;

        $build($application);
    }

    // Relationships --------------------------------------------------------------

    protected function creator()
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
}
