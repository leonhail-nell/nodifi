<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\Console;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\InitStatusesService;
use Illuminate\Support\Str;
use App\Http\Helpers\JsonApi\Resources;
use App\Jobs\CreateBox as BoxJob;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\StepStatus;
use App\Nodifi\Services\EvaluateStepStatesService as EvaluateService;

use App\Http\Helpers\JsonApi\Filters\RelationshipAuthFilter;

//use Illuminate\Support\Arr;

class InitDataService extends Service
{
    protected $name = 'init-data';
    protected $allowedActions = ['update'];
    protected $logTime = 0;
    protected $displayExecutionTime = false;

    protected function runService()
    {
        $data = $this->data()['data'] ?? null;
       
        if (empty($data)) {
            $this->responseStatus = 400;
            $this->responseData = ['message'=> 'Invalid request'];
            return;
        }

        

        // lets loop on init data to be procecessed
        $response = [];
        foreach ($data as $input) {
            $this->displayExecutionTime = !empty($input['debug']) ? true : false;  // change true to false if deployed to prod

            if (strtolower($input['type']) == 'init-flow') {
                $response['data'][] = $this->initProcessInitFlow($input);
            }
        }

        $this->responseStatus = 200;
        $this->responseData = $response;
    }

    /**
     * This will process the step initializeation
    *
    * @param Array $payload
    * @return response[]
    */
    private function initProcessInitFlow($payload)
    {
        $logTime = [];

        // get application based on guid in the request payload
        $this->getExecutionTime();
        $app = $this->getApp($payload['input']['guid']);
        $logTime['getApp'] =  $this->getExecutionTime(true);

        // validate app, returns an error array if app is invalid
        $isAppInvalid = $this->validateApp($app);
        if (($isAppInvalid)) {
            return $isAppInvalid;
        }

        // lets get the owner and user setting
        $owner = null;
        $user_setting = null;
        $this->getExecutionTime();
        if (!empty($app->owner_user_id)) {
            $userRel = $this->getUserInfo($app);

            // get the included owner and user setting
            $user = Resources::getClass('users')::where(['id' => $app->owner_user_id])->first();
            $owner = $this->attributesToFields($user, ['password'], 'users');
            $owner['relationships'] = $userRel;
            $user_setting = $user->userSetting()->first();
            $user_setting = $this->attributesToFields($user_setting, [], 'user-setting');
        }
        $logTime['user_setting'] =  $this->getExecutionTime(true);

        // get box info
        $this->getExecutionTime();
        $this->getBox($app->id);
        $logTime['get_box'] =  $this->getExecutionTime(true);

        // get url flow based on flow-slug in the request payload through the ini-dat config
        $flowSlug = $this->getUrlFlowSlug($payload['input']['slug'], $app);
        $flowData = $this->getFlowConfig($flowSlug);
        $flow = $this->attributesToFields($flowData, ['config'], 'flows');
        $flow['attributes']['config'] = $flowData->config;

        // run calculate service on app w/ app id
        $this->getExecutionTime();
        $this->runCalculate($app->id);
        $calculation = $this->attributesToFields($app->calculation()->first(), ['application_id', 'created_at', 'updated_at'], 'calculations');
        $logTime['calculate'] =  $this->getExecutionTime(true);
        

        $entityType = $payload['input']['entity-type'] ?? null;
        $entityId   = $payload['input']['entity-id'] ?? null;
        $entity = [
            'entity_type' =>  $entityType,
            'entity_id'   => $entityId
        ];

        $this->getExecutionTime();
        // check if the flow status and step statuses both exists for this combination of flow and app
        if (!$this->statusesExist($flowData, $app, $entityType, $entityId)) {
            // run init statuses service on a particular app if the statuses don't exist
            $this->runInitStatuses($flowSlug, $app, $entityType, $entityId);
            // lets evaluate the step status
            (new EvaluateService(null, false))->processInitialStates($flowData, $app);
        }

        // process flow status
        if (!empty($entityType) && !empty($entityId)) {
            $flowStatusData =  $app->flowStatuses()->where($entity)->get() ;
        } else {
            $flowStatusData =  $app->flowStatuses()->get() ;
        }

        $flow_statuses = [];
        foreach ($flowStatusData as $fs) {
            $flow_statuses[] =  $this->attributesToFields($fs, ['application_id', 'entity_type', 'created_at', 'updated_at'], 'flow-statuses');
        }

        $logTime['flow_status'] =  $this->getExecutionTime(true);


        $this->getExecutionTime();
        // get the included loan
        $loan_resource = $app->loan()->first();
        $loan = $this->attributesToFields($loan_resource, ['application_id', 'created_at', 'updated_at'], 'loans');
        $loan['relationships'] =  $this->getLoanRelationships($loan_resource);
        $logTime['loan'] =  $this->getExecutionTime(true);

        $this->getExecutionTime();
        // process step status
        $step_statuses = [];
        if (count($flowStatusData) < 1) {
            $step_statuses = 'error: No flow statuses created';
        } else {
            if (!empty($entityType) && !empty($entityId)) {
                $stepStatusData = $app->stepStatuses()->where(['flow_status_id'=> $flowStatusData[0]->id])->get();
            } else {
                $stepStatusData = $app->stepStatuses()->get();
            }
            foreach ($stepStatusData as $ss) {
                $step_statuses[] = $this->attributesToFields($ss, ['application_id', 'created_at', 'updated_at'], 'step-statuses');
            }
        }
        $logTime['step_status'] =  $this->getExecutionTime(true);


        $lenderSelected = $loan['attributes']['quoted_lender_selected'] ?? '';
        $term_group = $this->getTermGroupSlug($lenderSelected, $app);

        $this->getExecutionTime();
        $attr= $this->attributesToFields($app, [], 'applications');
        $id = strval($attr['id']);
        $attributes = $attr['attributes'];
        $relationships = $this->getApplicationRelationships($app);
        $logTime['app_relationships'] =  $this->getExecutionTime(true);


        $included = [];
        $included_list =  [$owner, $user_setting, $loan, $calculation, $flow_statuses, $step_statuses];
        foreach ($included_list as $included_resources) {
            if (!blank($included_resources)) {
                array_push($included, $included_resources);
            }
        }
        $included = $this->formatIncludedArr($included);

        // lets construct the response
        $response = [];
        data_set($response, 'type', 'init-flow');
        data_set($response, 'output.application.data.id', $id);
        data_set($response, 'output.application.data.attributes', $attributes);
        data_set($response, 'output.application.data.relationships', $relationships);
        data_set($response, 'output.application.included', $included);
        data_set($response, 'output.flow.data', $flow);
        data_set($response, 'output.term-group', $term_group);

        if ($this->displayExecutionTime)
            data_set($response, 'execution', $logTime);

        return $response;
    }

    /**
     * This will get the relationships of the loan resource
     *
     * @param loanResource
     * @return loanRelArr[]
     */
    private function getLoanRelationships($loanResource)
    {
        $loanRelationships = Resources::getRelatedAliases('loans');
        foreach ($loanRelationships as $loanRelationship) {
            if ($loanResource->{$loanRelationship}()->doesntExist()) {
                continue;
            }

            if ($loanRelationship === Str::plural($loanRelationship)) {
                $data = [[
                    'type' => $this->getRelationshipType(get_class($loanResource->{$loanRelationship}()->first())),
                    'id' => $loanResource->{$loanRelationship}()->first()->id
                ]];
            } else {
                $data = [
                    'type' => $this->getRelationshipType(get_class($loanResource->{$loanRelationship}()->first())),
                    'id' => $loanResource->{$loanRelationship}()->first()->id
                ];
            }

            $loanRelArr[] = [
                "$loanRelationship" => [
                    'data' => $data,
                ]
            ];
        }

        return $loanRelArr;
    }

    private function getRelationshipType($relationshipClass)
    {
        $_getModelConfigByClass = function ($model) use ($relationshipClass) {
            return $model['class'] == $relationshipClass;
        };

        $resource = array_keys(array_filter(config('models.tenants'), $_getModelConfigByClass));
        $resource = array_pop($resource);

        return $resource;
    }

    /**
     * This will format the included data array in the response
     *
     * @param inc_data_arr[]
     * @return inc_data_arr[]
     */
    private function formatIncludedArr($inc_data_arr)
    {
        $updated_inc_arr = [];

        foreach ($inc_data_arr as $key => $inc_val_arr) {
            if (isset($inc_val_arr[0])) { // is an array within an array
                foreach ($inc_val_arr as $inc_val) {
                    $inc_data_arr[] = $inc_val;
                }
                unset($inc_data_arr[$key]); // remove arrays within an array
            }
        }

        foreach ($inc_data_arr as $inc_data) { // copy to a new clean array to remove numberic keys
            $updated_inc_arr[] = $inc_data;
        }


        return $updated_inc_arr;
    }

    /**
     * This will return box data depending on the application id.
     * It always expects for application applicationId
     *
     * @param Integer $applicationId
     * @return response[]
     */
    private function getBox($applicationId)
    {
        $result = [
            'folder-status' => 'new',
            'data' => []
        ];
        // lets query if box folder exist
        $boxInfo = Resources::getClass('boxes')::where(['application_id' => $applicationId])->first();

        if (empty($boxInfo)) {
            // get the domain before dispatching the box job as this will return an error if not done beforehand
            $host = request()->getHost();
            $tenant = tenancy()->findByDomain($host);
            $domain = $tenant->domains[0];
            dispatch(new BoxJob($applicationId, $domain));
            return $result;
        }

        $data = $this->attributesToFields($boxInfo);

        $id = strval($data['id']);
        $attributes = $data['attributes'];

        $response = [];
        data_set($response, 'type', 'boxes');
        data_set($response, 'data.id', $id);
        data_set($response, 'data.attributes', $attributes);

        return $response;
    }

    /**
     * this will prepare the data of application
     * relationships
     *
     * @param Application $app
     * @return Array
     */
    private function getApplicationRelationships($app)
    {
        $requestUrl = url()->current();
        $entity = [];
        // excludeResource is base on namespace App\JsonApi\V1\Applications Schema;
        // values of resource might be remove or exclude. 
        $excludeResource = [
            'box'             => 'remove', 
            'event-logs'      => 'remove',
            'file-notes'      => 'remove',
            'lender-subs'     => 'remove',
            'mapping-results' => 'remove',
            'quote '          => 'remove',
            'sub'             => 'remove',
            'users'           => 'remove',
            'validations'     => 'remove',
            'flow-statuses'   => 'remove',
            'step-statuses'   => 'remove',
        ];

        $forceToObject = ['loans', 'groups', 'sub', 'users', 'bid', 'calculation']; // add value to one to one relationship resources
        $resultData = [];

        $relatedResource =  Resources::getRelatedAliases('applications');
        foreach ($relatedResource as $resourceName => $resource) {
            $data['data'] = in_array($resourceName, $forceToObject) ? null : [];

            if (in_array(strtolower($resourceName), array_keys($excludeResource))) {
                $excludeValue = $excludeResource[strtolower($resourceName)]; 

                if (strtolower($excludeValue) == 'exclude'){
                    $url = substr($requestUrl, 0, strpos($requestUrl, 'run'));
                    $data['data'][] = [
                        'meta'  => ['data-excluded' => 1],
                        'links' => [
                            'self'    => $url . 'applications/' . $app->id . '/relationships/' . $resourceName,
                            'related' => $url . 'applications/' . $app->id . '/' . $resourceName
                        ]
                    ];
                    $resultData[$resourceName] =   $data;
                }
                
                continue;
            }

            $filter = new RelationshipAuthFilter($app, $resource);
            $filter->run();
            if ($filter->isFiltered()) {
                $resultData[$resourceName] =   [
                    'data' => null,
                    'meta'  => ['data-filtered-by-auth' => 1],
                ];
                continue;
            }


            $items = $app->{$resource}()->get();

            foreach ($items as $item) {
                $type =  empty($item->type) ? $item->baseRoute : $item->type;
                $type = empty($type) ? $resourceName : $type;

                $dataTmp = [
                    'type' => $type,
                    'id'   => strval($item->id) ,
                ];

                if (in_array($type, $forceToObject)) {
                    $data['data'] = $dataTmp;
                    continue;
                }

                $data['data'][] = $dataTmp;
            }

            $resultData[$resourceName] =   $data;
        }

        return $resultData;
    }


    /**
     * @param String $guid
     * @return Application
     */
    private function getApp($guid)
    {
        return Resources::getClass('applications')::guid($guid);
    }


    /**
     * @param Integer $applicationId
     * @return void
     */
    private function runCalculate($applicationId)
    {
        $calculate = new CalculateService(["data" => ["application-id" => $applicationId]]);
        $calculate->runService();
    }

    /**
     * @param String $slug
     * @param Application $app
     * @return flowSlug
     */
    private function getUrlFlowSlug($slug, $app)
    {
        // Artisan::call('config:clear');  //its not needed, it will rely on deployment process
        $config = config('nodifi-api-service-init-data');

        if ($this->isAsset($app)) {
            return $config['flow_group'][$slug]['asset'] ?? $config['flow_group'][$slug]['default'] ?? $slug;
        }
        return $config['flow_group'][$slug]['default'] ?? $slug;
    }

    /**
     *
     * @param String $flowSlug
     * @return flow config
     */
    private function getFlowConfig($flowSlug)
    {
        return Flow::where('slug', $flowSlug)->first() ?? null;
    }

    /**
     * @param String $flowSlug
     * @param Application $app
     * @param String $entityType
     * @param String|Integer $entityId
     * @return void
     */
    private function runInitStatuses($flowSlug, $app, $entityType = null, $entityId = null)
    {
        $initStatuses = new InitStatusesService([]);
        $initStatuses->setParams($flowSlug, $app, $entityType, $entityId);
        $initStatuses->runService();
    }

    /**
     * This will just prepare the data to needed format
     *
     * @param Object $resourceData
     * @param Array $exceptFields
     * @return Array
     */
    private function attributesToFields($resourceData, $exceptFields = [], $resourceType = '')
    {
        $id = $resourceData->id ?? null;
        $fieldValueToString = [
                    'id',
                    'source_application_id',
                    'group_id',
                    'owner_user_id',
                    'source_application_id',
                    'entity_id',
                    'flow_id',
                    'flow_status_id',
                    'step_id',
                ];

        $attributes = [];

        foreach ($resourceData->getAttributes() as $k => $v) {
            if (in_array($k, $exceptFields) || $k == 'id') {
                continue;
            }

            $key = str_replace('_', '-', $k);
            $attributes[$key] = in_array($k, $fieldValueToString) && !empty($v) ? strval($v) : $v;
        }


        //lets modify the result if flow status
        if ($resourceType == 'flow-statuses') {
            $relationships['flow']['data'] = [
                    'type' => 'flow',
                    'id'   => $attributes['flow-id']
            ];

            $relationships['entity']['data'] = [
                'type' => $resourceData->entity_type,
                'id'   => $attributes['entity-id']
            ];

            unset($attributes['flow-id']);
            unset($attributes['entity-id']);
        }

        //lets modify the result if step-status
        if ($resourceType == 'step-statuses') {
            $relationships['flow-status']['data'] = [
                    'type' => 'flow-statuses',
                    'id'   => $attributes['flow-status-id']
            ];

            $relationships['step']['data'] = [
                'type' => 'steps',
                'id'   => $attributes['step-id']
            ];

            unset($attributes['flow-status-id']);
            unset($attributes['step-id']);
        }

        $result = [
            'type' => $resourceType,
            'id' => strval($id),
            'attributes' => $attributes
        ];

        if (in_array($resourceType, ['step-statuses', 'flow-statuses'])) {
            $result['relationships'] =  $relationships;
        }

        return $result;
    }

    /**
     * @param Application $app
     * @return Boolean
     */
    private function isAsset($app)
    {
        return $app->loan()->first()->loan_type === 'Asset Finance' ? true : false;
    }

    /**
     * @param String $lender
     * @param Application $app
     * @return termGroupSlug
     */
    private function getTermGroupSlug($lender, $app)
    {
        // Artisan::call('config:clear');  //its not needed, it will rely on deployment process
        $config = config('nodifi-api-service-init-data');

        if ($this->isIndividual($app)) {
            return $config['term_group'][$lender]['individual'] ?? $config['term_group'][$lender]['default'] ?? null;
        }

        return $config['term_group'][$lender]['joint'] ?? $config['term_group'][$lender]['default'] ?? null;
    }

    /**
     * @param Application $app
     * @return boolean
     */
    private function isIndividual($app)
    {
        return strpos($app->calculation()->first()->application_type, 'Individual') ? true : false;
    }

    /**
     * @param String $flowSlug
     * @param Application $app
     * @param String $entityType
     * @param String|Integer $entityId
     * @return boolean
     */
    private function statusesExist($flow, $app, $entityType = null, $entityId = null)
    {
        if ($flow) {
            if ($entityType && $entityId) {
                $flowStatus = FlowStatus::where([
                    'flow_id' => $flow->id,
                    'application_id' => $app->id,
                    'entity_type' => $entityType,
                    'entity_id' => $entityId
                ])->first() ?? null;
            } else {
                $flowStatus = FlowStatus::where([
                    'flow_id' => $flow->id,
                    'application_id' => $app->id
                ])->first() ?? null;
            }

            if ($flowStatus) {
                if (StepStatus::where('flow_status_id', $flowStatus->id)->first()) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param Application $app
     * @return Array|Null
     */
    private function validateApp($app)
    {
        if (empty($app->id)) {
            return [
                'type'    => 'init-flow',
                'output'  => null,
                'message' => 'Application not found',
            ];
        }

        if (!$this->isAppAccessible($app)) {
            abort(403, 'Forbidden Access.');
        }

        return null;
    }

    /**
     * @param String $action
     * @return Boolean
     */
    private function isAppAccessible($app)
    {
        return $app->accessible($this->allowedActions[0]);
    }

    /**
     * This will get the app owner information
     */
    private function getUserInfo($app)
    {
        $forceToObject = [];
        $excludeResources = ['owned-applications', 'applications', 'committed-commitments', 'quote-settings',
                        'committer-commitments', 'event-logs'];
        $resultData = [];

        $userObj = Resources::getClass('users')::where(['id' => $app->owner_user_id])->first();

        // lets get the user setting
        $setting =  $userObj->userSetting()->first();
        $uSettingRel = [
                'type' => $this->getRelationshipType(get_class($setting)),
                'id'   => $setting->id
        ];

        // lets get the roles
        $roles = $userObj->roles()->get();
        $uRole = [];
        foreach ($roles as $role) {
            $uRole[] = [
                'type' => $role->type,
                'id'   => $role->id
            ];
        }


        // lets get the groups
        $groups = $userObj->groups()->get();
        $uGroups = [];
        foreach ($groups as $group) {
            $uGroups[] = [
                'type' => $group->type,
                'id'   => $group->id
            ];
        }

        data_set($result, 'user-settings', $uSettingRel);
        data_set($result, 'roles', $uRole);
        data_set($result, 'groups', $uGroups);

        return $result;
    }

    private function getExecutionTime($returnResult = false) {
        if (!$returnResult) {
            $this->logTime = microtime(true); 
            return;
        }
        
        $time_end = microtime(true);
        return round(($time_end - $this->logTime), 4);
    }
}
