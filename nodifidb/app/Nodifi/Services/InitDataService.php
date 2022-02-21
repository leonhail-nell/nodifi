<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Http\Resources\Json\Resource;
use App\Jobs\CreateBox as BoxJob;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        $data = $this->data()['data'] ?? null;

        if (empty($data)) {
            $message = 'Invalid request';
            $this->responseStatus = 400;
            $this->responseData = $this->formatResponseData(
                compact('message'), 'error', 'init-data-settings.response_format');
            return;
        }

        // lets loop on init data to be procecessed
        $response = [];
        foreach($data as $init) {
            if (strtolower($init['type']) == 'init-step') {
                $response = $this->initProcessInitStep($init);
            }
        }

        $this->responseStatus = 200;
        $this->responseData = $response;

    }

    /**
     * This will process the step initializeation
     */
    private function initProcessInitStep($payload) {


        $box = $this->getBox(3);

        return $this->formatResponseData(
            compact(
                'box'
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

        $id = $boxInfo->id;
        $attributes = [
            'folder'         => $boxInfo->folder,
            'iframe_url'     => $boxInfo->iframe_url,
            'token'          => $boxInfo->token,
            'b2c_folder'     => $boxInfo->b2c_folder,
            'b2c_iframe_url' => $boxInfo->b2c_iframe_url,
            'b2c_token'      => $boxInfo->b2c_token,
        ];

        return $this->formatResponseData(
            compact(
                'id',
                'attributes'
            ), 
            'standard',
            'init-data-settings.response_format');
    }
}
