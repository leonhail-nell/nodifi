<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        $attributes = $this->data();
        $others = ['result of other data'];
        $relationships = ['result of relationship'];
        
        
        $this->responseStatus = 200;
        $this->responseData = $this->formatResponseData(
            compact(
                'others',
                'attributes',
                'relationships'
            ), 
            'default',
            'init-data-settings.response_format');
       
    }
}
