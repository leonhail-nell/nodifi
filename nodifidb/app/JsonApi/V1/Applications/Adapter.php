<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Nodifi\ExpandLeadToFullAppHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Illuminate\Support\Facades\Auth;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;

class Adapter extends BaseAdapter
{
    CONST TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    CONST TEMPLATE_PATH_LINUX 	= 'app/Http/Templates';

    protected $resourceType = 'applications';

    protected function creating($application, ResourceObject $resource)
    {
        $this->attachCreator($application);
    }

    protected function created(Application $application)
    {
        $this->attachUser($application);
        $this->makeTemplate($application);
    }
    
    protected function updated(Application $application)
    {
        $this->expandLead($application);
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
    
    private function expandLead($application)
    {
        $expand_inputs = config('lead.expand');
        
        if (!isset($expand_inputs)) return;
        
        // retrieve leads for this application
        $leads = Lead::where('application_id', $application->id)->get();
        
        if (count($leads) == 0) {
            abort(400, 'Expansion failed. No Leads for this particular application.');
        }
        
        foreach ($leads as $lead) {
            $lead_ids_arr[] = $lead->id;
        }
        
        $lead_ids_input_arr = explode(',', $expand_inputs['ids']);
        
        foreach ($lead_ids_input_arr as $lead_id_input) {
            if (!in_array($lead_id_input, $lead_ids_arr)) {
                abort(400, 'Expansion failed. Leads must all belong to the application.');
            }
        }
        
        // get the latest of the leads for an application
        $latest_lead_id_input = max($lead_ids_input_arr);
    
        // only expand the latest of the leads
        ExpandLeadToFullAppHelpers::expandTo($expand_inputs['type'], $latest_lead_id_input);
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
