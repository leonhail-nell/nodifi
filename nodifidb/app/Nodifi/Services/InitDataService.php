<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Http\Helpers\JsonApi\Resources;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        $this->setClassVars();
        $this->runCalculate();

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
            'init-data-settings.response_format'
        );


        $flow = ['this is the flow record'];

        $this->responseStatus = 200;
        $this->responseData = $this->formatResponseData(
            compact(
                'application',
                'flow'
            ),
            'init_flow',
            'init-data-settings.response_format'
        );
    }

    private function setClassVars()
    {
        $this->app = $this->getApp();
        dd($this->app);
    }

    private function getApp()
    {
        return Resources::getClass('applications')::guid($this->data()['data']['input']['guid']);
    }

    private function runCalculate()
    {
        $calculate = new CalculateService(["data" => ["application-id" => $this->app->id]]);
        $calculate->runService();
    }
}
