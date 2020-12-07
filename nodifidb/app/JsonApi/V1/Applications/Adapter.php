<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Application;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    CONST TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    CONST TEMPLATE_PATH_LINUX 	= 'app/Http/Templates';

    protected $resourceType = 'applications';

    protected function creating(Application $application)
    {
        $this->attachCreator($application);
    }

    protected function created(Application $application)
    {
        $this->attachUser($application);
        $this->makeTemplate($application);
    }

    // We will not use template generation for update for now
    // protected function updated(Application $application)
    // {
    //     $this->makeTemplate($application);
    // }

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

    protected function filterSelf($query)
    {
        $authUser = Auth::user();

        if ($authUser)
        {
            if ($authUser->roles()->whereIn('id', ['1-1', '2-1', '2-2'])->exists()) {
                return;
            }
            else
            {
                /**
                 * Note:
                 * * The following code generates this query:
                 *
                    left join application_user au
                        on applications.id = au.application_id
                    where
                        (created_by_user_id is null and au.application_id is null) or
                        (created_by_user_id = 2 or au.user_id = 2)

                 * * See link for other details: https://laravel.com/docs/6.x/queries#where-clauses
                 */

                $filterMyApps = function($query) use ($authUser) {
                    $query->where('applications.created_by_user_id', $authUser->id)
                          ->orWhere('au.user_id', $authUser->id);
                };

                $filterGuestApps = function($query) {
                    $query->whereNull('applications.created_by_user_id')
                          ->whereNull('au.application_id');
                };

                $query
                    ->leftJoin('application_user as au', 'applications.id', '=', 'au.application_id')
                    ->where($filterMyApps)->orWhere($filterGuestApps);
            }
        }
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
}
