<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        // prepare all records
        $attributes = $this->data();
        $others = ['result of other data'];
        $relationships = ['loop' => 'result of relationship'];
        
        // put all application records in appliaction variable
        $application =  $this->formatResponseData(
            compact(
                'others',
                'attributes',
                'relationships'
            ), 
            'standard',
            'init-data-settings.response_format');


        $flow = ['this is the flow record'];

        $this->responseStatus = 200;
        $this->responseData = $this->formatResponseData(
            compact(
                'application',
                'flow'
            ), 
            'init_flow',
            'init-data-settings.response_format');
       
    }
}
