<?php

namespace App\JsonApi\V1\Boxes;

use App\JsonApi\V1\BaseAdapter;
use App\Models\Application\Box;

use App\Http\Helpers\Boxapi\BoxAppUser;

use App\Http\Controllers\BoxController;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'boxes';
    
    protected function created(Box $box)
    {
        $boxProcess = new BoxController();
        $boxData = $boxProcess->createFolder($box->application_id);
        
        foreach ($boxData as $key => $value) {
            $box->{$key} = $value;
        }
        
        $box->save();
    }
    
    protected function updated(Box $box)
    {
        $boxAPI = new BoxAppUser();
        $refresh_token = $boxAPI->get_token();
        
        $iframe_url = config('app.url')."/api/v1/box/".$box->folder."/".$refresh_token;
        
        $box->token = $refresh_token;
        $box->iframe_url = $iframe_url;
        
        $box->save();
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
