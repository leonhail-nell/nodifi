<?php

namespace App\JsonApi\V1\Boxes;

use App\JsonApi\V1\BaseAdapter;
use App\Models\Application\Box;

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
