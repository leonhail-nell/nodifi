<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\InitStatusesService;
use Illuminate\Support\Facades\Artisan;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Http\Resources\Json\Resource;
use App\Jobs\CreateBox as BoxJob;
use App\Models\Flex\Flow;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        $data = $this->data()['data'] ?? null;

        if (empty($data)) {
            $message = 'Invalid request';
            $this->responseStatus = 400;
            $this->responseData = $this->formatResponseData(compact('message'), 'error', 'init-data-settings.response_format');
            return;
        }

        // lets loop on init data to be procecessed
        $response = [];
        foreach($data as $input) {
            if (strtolower($input['type']) == 'init-flow') {
                $response['data'][] = $this->initProcessInitFlow($input);
            }
        }

        $this->responseStatus = 200;
        $this->responseData = $response;

    }

    /**
     * ========= INIT-STEP ======================
     * This will process the step initializeation 
     */
    private function initProcessInitFlow($payload) {
        // get application based on guid in the request payload
        $app = $this->getApp($payload['input']['guid']);

        if(empty($app->id)) {
            $message = 'Application not found';
            $output  = $this->formatResponseData(compact('message'), 'error', 'init-data-settings.response_format');
            return $this->formatResponseData(compact('output'), 'init_flow', 'init-data-settings.response_format');
        }

        $application = $this->attributesToFields($app);

        // get box info
        $box = $this->getBox($app->id);

        // get url flow based on flow-slug in the request payload through the init-data-settings config
        $flowSlug = $this->getUrlFlowSlug($payload['input']['slug']);
        $flowConfig = $this->getFlowConfig($flowSlug);
        $flow = [
            'flow-slug' => $flowSlug, 
            'config'    =>  $flowConfig
        ];

         // run calculate service on app w/ app id
         $this->runCalculate($app->id);

        // run init statuses service on app w/ app id
        $this->runInitStatuses($app->id, $flowSlug);

        return $this->formatResponseData(
            compact(
                'box',
                'flow',
                'application'
            ), 
            'init_flow',
            'init-data-settings.response_format');
    }


    /**
     * This will return box data depending on the application id.
     * It always expects for application applicationId
     */
    private function getBox($applicationId) {
        $result = [
            'folder-status' => 'new',
            'data' => []
        ];
        // lets query if box folder exist
        $boxInfo = Resources::getClass('boxes')::where(['application_id' => $applicationId])->first();

        if (empty($boxInfo)) { 
            dispatch(new BoxJob($applicationId));
            return $result;
        } 

        $data = $this->attributesToFields($boxInfo);
        
        $id = $data['id'];
        $attributes = $data['attributes'];

        return $this->formatResponseData(
            compact(
                'id',
                'attributes'
            ),
            'standard',
            'init-data-settings.response_format'
        );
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
    private function getUrlFlowSlug($slug)
    {
        Artisan::call('config:clear');
        $config = config('init-data-settings');
        
        return isset($config['flow_group'][$slug]['asset']) ? $config['flow_group'][$slug]['asset'] : $config['flow_group'][$slug]['default'];
    }

    /**
     *
     * @param [type] $flowSlug
     * @return flow config
     */
    private function getFlowConfig($flowSlug)
    {
        return Flow::where('slug', $flowSlug)->first()->config ?? null;
    }

    /**
     * @param [type] $applicationId
     * @param [type] $flow
     * @return void
     */
    private function runInitStatuses($applicationId, $flowSlug)
    {
        $initStatuses = new InitStatusesService(["data" => ["application-id" =>'"'.$applicationId.'"']]);
        $initStatuses->setParams( $flowSlug);
        $initStatuses->runService();
    }

     /**
     * This will just prepare the data to needed format
     */
    private function attributesToFields($resourceData, $exceptFields = []) {
        $id = $resourceData->id ?? null;
        $attributes = [];    
        foreach($resourceData->getAttributes() as $k => $v) {
            if (in_array($k, $exceptFields) || $k == 'id')
                continue;

            $attributes[$k] = $v;
        }

        return [
            'id' => $id,
            'attributes' => $attributes
        ];
    }

}
