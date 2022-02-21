<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\InitStatusesService;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Artisan;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        // prepare all records
        $attributes = $this->data();
        $others = ['result of other data'];
        $relationships = ['loop' => 'result of relationship'];

        // get application based on guid in the request payload
        $app = $this->getApp($attributes['data']['input']['guid']);

        // run calculate service on app w/ app id
        $this->runCalculate($app->id);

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

        // get url flow based on flow-slug in the request payload through the init-data-settings config
        $flow = $this->getUrlFlow($attributes['data']['input']['flow-slug']);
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

        // run init statuses service on app w/ app id
        $this->runInitStatuses($app->id, $flow);
    }

    /**
     * @param [type] $guid
     * @return application
     */
    private function getApp($guid)
    {
        return Resources::getClass('applications')::guid($guid);
    }

    /**
     * @param [type] $applicationId
     * @return void
     */
    private function runCalculate($applicationId)
    {
        $calculate = new CalculateService(["data" => ["application-id" => $applicationId]]);
        $calculate->runService();
    }

    /**
     * @param [type] $slug
     * @return flow
     */
    private function getUrlFlow($slug)
    {
        Artisan::call('config:clear');
        $config = config('init-data-settings');

        return isset($config['flow_group'][$slug]['asset']) ? $config['flow_group'][$slug]['asset'] : $config['flow_group'][$slug]['default'];
    }

    /**
     * @param [type] $applicationId
     * @param [type] $flow
     * @return void
     */
    private function runInitStatuses($applicationId, $flow)
    {
        $initStatuses = new InitStatusesService(["data" => ["application-id" => $applicationId]]);
        $initStatuses->runService();
    }
}
