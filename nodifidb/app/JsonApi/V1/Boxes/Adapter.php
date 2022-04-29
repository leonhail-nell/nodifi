<?php

namespace App\JsonApi\V1\Boxes;

use App\Http\Controllers\BoxController;
use App\Http\Helpers\Boxapi\BoxAppUser;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'boxes';

    protected function created($box)
    {
        parent::created($box);
        
        if(config('boxapi.enabled')){
            $boxProcess = new BoxController();
            $boxData = $boxProcess->createFolder($box->application_id);

            foreach ($boxData as $key => $value) {
                $box->{$key} = $value;
            }

            $box->save();
        }
        
    }

    protected function updated($box)
    {
        parent::updated($box);

        if(config('boxapi.enabled')){
            $boxAPI = new BoxAppUser();

            $refresh_token = $boxAPI->get_token();
            $iframe_url = config('app.url').'/box/'.$box->folder.'/'.$refresh_token;
            $box->token = $refresh_token;
            $box->iframe_url = $iframe_url;

            $b2c_refresh_token = $boxAPI->get_token();
            $b2c_iframe_url = config('app.url').'/box/'.$box->b2c_folder.'/'.$b2c_refresh_token;
            $box->b2c_token = $b2c_refresh_token;
            $box->b2c_iframe_url = $b2c_iframe_url;

            $box->save();
        }
        
    }

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
