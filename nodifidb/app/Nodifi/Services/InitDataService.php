<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Filters\RelationshipAuthFilter;
use App\Http\Helpers\JsonApi\Resources;
use App\Jobs\CreateBox as BoxJob;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Service;
use App\Nodifi\Services\EvaluateStepStatesService as EvaluateService;
use App\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

//use Illuminate\Support\Arr;

class InitDataService extends Service
{
    protected $name = 'init-data';
    protected $allowedActions = ['update'];
    protected $logTime = 0;
    protected $displayExecutionTime = true;
    protected Application $application;

    protected function runService()
    {
        $data = $this->data('data');

        if (empty($data)) {
            $this->responseStatus = 400;
            $this->responseData = ['message'=> 'Invalid request'];

            return;
        }

        // lets loop on init data to be procecessed
        $response = [];
        foreach ($data as $input) {
            $this->displayExecutionTime = ! empty($input['debug']) ? true : false;  // change true to false if deployed to prod

            if (strtolower($input['type']) == 'init-flow') {
                $response['data'][] = $this->initProcessInitFlow($input);
            }
        }

        $this->responseStatus = 200;
        $this->responseData = $response;
    }

    /**
     * This will process the step initializeation.
     *
     * @param array $payload
     * @return response[]
     */
    private function initProcessInitFlow($payload)
    {
        $logTime = [];

        // get application based on guid in the request payload
        $this->getExecutionTime();
        $this->getApp($payload['input']['guid']);
        $logTime['getApp'] = $this->getExecutionTime(true);

        // validate app, returns an error array if app is invalid
        if ($appInvalid = $this->validateApp()) {
            return $appInvalid;
        }

        // lets get the owner and user setting
        $owner = null;
        $user_setting = null;
        $this->getExecutionTime();
        if (! empty($this->application->owner_user_id)) {
            // get the included owner and user setting
            $owner = $this->attributesToFields($this->application->owner, ['password'], 'users');
            $owner['relationships'] = $this->getUserInfo();
            $user_setting = $this->attributesToFields($this->application->owner->userSetting, [], 'user-setting');
        }
        $logTime['user_setting'] = $this->getExecutionTime(true);

        // get box info
        $this->getExecutionTime();
        $box = $this->getBox();
        $logTime['get_box'] = $this->getExecutionTime(true);

        // get url flow based on flow-slug in the request payload through the ini-dat config
        $flowSlug = $this->getUrlFlowSlug($payload['input']['slug']);
        $flowData = $this->getFlowConfig($flowSlug);
        $flow = $this->attributesToFields($flowData, ['config'], 'flows');
        $flow['attributes']['config'] = $flowData->config;

        // run calculate service on app w/ app id
        $this->getExecutionTime();
        $this->runCalculate();
        $calculation = $this->attributesToFields($this->application->calculation, ['application_id', 'created_at', 'updated_at'], 'calculations');
        $logTime['calculate'] = $this->getExecutionTime(true);

        $entityType = $payload['input']['entity-type'] ?? null;
        $entityId = $payload['input']['entity-id'] ?? null;

        $this->getExecutionTime();
        // check if the flow status and step statuses both exists for this combination of flow and app
        if (! $this->statusesExist($flowData, $entityType, $entityId)) {
            // run init statuses service on a particular app if the statuses don't exist
            $this->runInitStatuses($flowSlug, $entityType, $entityId);
        }

        // lets evaluate the step status regardless if its newly created steps or not because
        // there are instancess the we need to evaluate the states of steps every refresh of the page
        // and not just evaluate after creation of the steps
        (new EvaluateService(null, false))->processInitialStates($flowData, $this->application);

        // process flow status
        $this->application->load('flowStatuses', 'stepStatuses');
        if (! empty($entityType) && ! empty($entityId)) {
            $flowStatusData = $this->application->flowStatuses->filter(function (FlowStatus $status) use ($entityType, $entityId) {
                return $status->entity_type === $entityType
                    && $status->entity_id == $entityId;
            });
        } else {
            $flowStatusData = $this->application->flowStatuses;
        }

        $flow_statuses = [];
        foreach ($flowStatusData as $fs) {
            $flow_statuses[] = $this->attributesToFields($fs, ['application_id', 'entity_type', 'created_at', 'updated_at'], 'flow-statuses');
        }

        $logTime['flow_status'] = $this->getExecutionTime(true);

        $this->getExecutionTime();
        // get the included loan
        $loan_resource = $this->application->loan;
        $loan = [];
        if ($loan_resource) {
            $loan = $this->attributesToFields($loan_resource, ['application_id', 'created_at', 'updated_at'], 'loans');
            $loan['relationships'] = $this->getModelRelationship($loan_resource, 'loans');
            $logTime['loan'] = $this->getExecutionTime(true);
        }

        $this->getExecutionTime();
        // process step status
        $step_statuses = [];
        if (count($flowStatusData) < 1) {
            $step_statuses = 'error: No flow statuses created';
        } else {
            $stepStatusData = $this->application->stepStatuses;
            foreach ($stepStatusData as $ss) {
                $step_statuses[] = $this->attributesToFields($ss, ['application_id', 'created_at', 'updated_at'], 'step-statuses');
            }
        }
        $logTime['step_status'] = $this->getExecutionTime(true);
        $term_group = $this->getTermGroupSlug();

        $this->getExecutionTime();
        // get the commitments per lender (per term group)
        $commitments = null;
        $lenderCommitment = $this->application->commitments()->whereHas('terms', function ($query) use ($term_group) {
            $query->whereHas('termGroups', function ($query2) use ($term_group) {
                $query2->where('term_groups.slug', $term_group);
            });
        })->first();

        if (! blank($lenderCommitment)) {
            $commitments = $this->attributesToFields($lenderCommitment, ['application_id', 'created_at', 'updated_at'], 'commitments');

            if (isset($commitments['relationships'])) {
                $commitments['relationships'] = $this->getModelRelationship($lenderCommitment, 'commitments');
            }
        }
        $logTime['commitments'] = $this->getExecutionTime(true);

        $this->getExecutionTime();
        $attr = $this->attributesToFields($this->application, [], 'applications');
        $id = strval($attr['id']);
        $attributes = $attr['attributes'];
        $logTime['app_relationships'] = $this->getExecutionTime(true);

        $relationships = $this->getApplicationRelationships();
        $relationships['box'] = $box; // We remove the box in the application relationship because we rely on the box result.

        $included = [];
        $included_list = [$owner, $user_setting, $loan, $calculation, $flow_statuses, $step_statuses];
        foreach ($included_list as $included_resources) {
            if (! blank($included_resources)) {
                array_push($included, $included_resources);
            }
        }
        $included = $this->formatIncludedArr($included);

        // lets construct the response
        $response = [];
        data_set($response, 'type', 'init-flow');
        data_set($response, 'output.application.data.type', 'applications');
        data_set($response, 'output.application.data.id', $id);
        data_set($response, 'output.application.data.type', 'applications');
        data_set($response, 'output.application.data.attributes', $attributes);
        data_set($response, 'output.application.data.relationships', $relationships);
        data_set($response, 'output.application.included', $included);
        data_set($response, 'output.flow.data', $flow);
        data_set($response, 'output.term-group', $term_group);
        data_set($response, 'output.commitment', $commitments);

        if ($this->displayExecutionTime) {
            data_set($response, 'execution', $logTime);
        }

        return $response;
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
     * This will format the included data array in the response.
     *
     * @param inc_data_arr[]
     * @return inc_data_arr[]
     */
    private function formatIncludedArr($inc_data_arr)
    {
        $updated_inc_arr = [];

        foreach ($inc_data_arr as $key => $inc_val_arr) {
            if (isset($inc_val_arr[0])) { // is an array within an array

                if (! is_array($inc_val_arr)) {
                    $inc_data_arr[] = $inc_val_arr;
                } else {
                    foreach ($inc_val_arr as $inc_val) {
                        $inc_data_arr[] = $inc_val;
                    }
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
     * It always expects for application applicationId.
     *
     * @return array
     */
    private function getBox()
    {
        $result = [
            'folder-status' => 'new',
            'data' => [],
        ];

        if (empty($boxInfo = $this->application->box)) {
            // get the domain before dispatching the box job as this will return an error if not done beforehand
            $host = request()->getHost();
            $tenant = tenancy()->findByDomain($host);
            $domain = $tenant->domains[0];

            if (config('services.box.enabled')) {
                dispatch(new BoxJob($this->application->id, $domain));
            }

            return $result;
        }

        $data = $this->attributesToFields($boxInfo);

        return array_merge($result, [
            'type' => 'boxes',
            'data' => [
                'id' => strval($data['id']),
                'attributes' => $data['attributes'],
            ],
        ]);
    }

    /**
     * this will prepare the data of application relationships.
     */
    private function getApplicationRelationships(): array
    {
        $requestUrl = url()->current();
        $entity = [];
        // excludeResource is base on namespace App\JsonApi\V1\Applications Schema;
        // values of resource might be remove or exclude.
        $excludeResource = [
            'box'             => 'remove',
            'event-logs'      => 'remove',
            'file-notes'      => 'remove',
            'lender-submissions'     => 'remove',
            'mapping-results' => 'remove',
            'quote '          => 'remove',
            'sub'             => 'remove',
            'users'           => 'remove',
            'commitments'     => 'remove',  // will remove in application relationships response because we will format this per lender
            'validations'     => 'remove',
            'flow-statuses'   => 'remove',
            'step-statuses'   => 'remove',
        ];

        $forceToObject = ['loans', 'groups', 'sub', 'users', 'bid', 'calculation']; // add value to one to one relationship resources
        $resultData = [];

        $relatedResource = Resources::getRelatedAliases('applications');
        foreach ($relatedResource as $resourceName => $resource) {
            $data['data'] = in_array($resourceName, $forceToObject) ? null : [];

            if (in_array(strtolower($resourceName), array_keys($excludeResource))) {
                $excludeValue = $excludeResource[strtolower($resourceName)];

                if (strtolower($excludeValue) == 'exclude') {
                    $url = substr($requestUrl, 0, strpos($requestUrl, 'run'));
                    $data['data'][] = [
                        'meta'  => ['data-excluded' => 1],
                        'links' => [
                            'self'    => $url.'applications/'.$this->application->id.'/relationships/'.$resourceName,
                            'related' => $url.'applications/'.$this->application->id.'/'.$resourceName,
                        ],
                    ];
                    $resultData[$resourceName] = $data;
                }

                continue;
            }

            $filter = new RelationshipAuthFilter($this->application, $resource);
            $filter->run();
            if ($filter->isFiltered()) {
                $resultData[$resourceName] = [
                    'data' => null,
                    'meta'  => ['data-filtered-by-auth' => 1],
                ];
                continue;
            }

            if (($items = $this->application->{$resource}) instanceof Model) {
                $items = collect([$items]);
            } elseif (is_null($items)) {
                $items = collect();
            }

            foreach ($items as $item) {
                $type = empty($item->type) ? $item->baseRoute : $item->type;
                $type = empty($type) ? $resourceName : $type;

                $dataTmp = [
                    'type' => $type,
                    'id'   => strval($item->id),
                ];

                if (in_array($type, $forceToObject)) {
                    $data['data'] = $dataTmp;
                    continue;
                }

                $data['data'][] = $dataTmp;
            }

            $resultData[$resourceName] = $data;
        }

        return $resultData;
    }

    /**
     * Not assigning resource data return to this->application since it requires an application.
     */
    private function getApp(string $guid): Application
    {
        return $this->application = Resources::getModel('applications')
            ->with([
                'box',
                'owner' => fn ($query) => $query->with('userSetting', 'roles', 'groups'),
                ...array_values(Arr::except(Resources::getRelatedAliases('applications'), ['box', 'owner'])),
            ])
            ->where('guid', $guid)
            ->firstOrFail();
    }

    private function runCalculate(): void
    {
        (new CalculateService(['data' => ['application-id' => $this->application]]))->runService();
    }

    private function getUrlFlowSlug(string $slug): string
    {
        $config = config('nodifi-api-service-init-data');
        $default = $this->getDefaultFlow($slug, $config);

        abort_unless(data_get($config, "flow_group.{$slug}"), 422);

        if ($this->isAsset()) {
            return data_get($config, "flow_group.{$slug}.asset", $default);
        }

        return $default;
    }

    private function getDefaultFlow(string $slug, array $config): ?string
    {
        return with(getCurrentTenantSubDomain(), function (string $tenant) use ($config, $slug): ?string {
            return data_get($config, "flow_group.{$slug}.{$tenant}") ?: data_get($config, "flow_group.{$slug}.default");
        });
    }

    private function getFlowConfig(string $flowSlug): ?Flow
    {
        return Flow::with('statuses', 'stepStatuses.step')->firstWhere('slug', $flowSlug);
    }

    /**
     * @param string $flowSlug
     * @param string $entityType
     * @param string|int $entityId
     * @return void
     */
    private function runInitStatuses($flowSlug, $entityType = null, $entityId = null)
    {
        $initStatuses = new InitStatusesService([]);
        $initStatuses->setParams($flowSlug, $this->application, $entityType, $entityId);
        $initStatuses->runService();
    }

    /**
     * This will just prepare the data to needed format.
     *
     * @param object $resourceData
     * @param array $exceptFields
     * @return array
     */
    private function attributesToFields($resourceData, $exceptFields = [], $resourceType = '')
    {
        if (! $resourceData) {
            return [];
        }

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
            $attributes[$key] = in_array($k, $fieldValueToString) && ! empty($v) ? strval($v) : $v;
        }

        //lets modify the result if flow status
        if ($resourceType == 'flow-statuses') {
            $relationships['flow']['data'] = [
                    'type' => 'flow',
                    'id'   => $attributes['flow-id'],
            ];

            $relationships['entity']['data'] = [
                'type' => $resourceData->entity_type,
                'id'   => $attributes['entity-id'] ?? null,
            ];

            unset($attributes['flow-id']);
            unset($attributes['entity-id']);
        }

        //lets modify the result if step-status
        if ($resourceType == 'step-statuses') {
            $relationships['flow-status']['data'] = [
                    'type' => 'flow-statuses',
                    'id'   => $attributes['flow-status-id'],
            ];

            $relationships['step']['data'] = [
                'type' => 'steps',
                'id'   => $attributes['step-id'],
            ];

            unset($attributes['flow-status-id']);
            unset($attributes['step-id']);
        }

        $result = [
            'type' => $resourceType,
            'id' => strval($id),
            'attributes' => $attributes,
        ];

        if (in_array($resourceType, ['step-statuses', 'flow-statuses'])) {
            $result['relationships'] = $relationships;
        }

        return $result;
    }

    private function isAsset(): bool
    {
        return optional($this->application->loan)->loan_type === 'Asset Finance';
    }

    private function getTermGroupSlug(): ?string
    {
        if (empty($lenderSelected = ($this->application->selectionLenderQuoteAlgorithm()->slug ?? null))) {
            return null;
        }

        if (empty($lender = (Lender::fromQuoteAlgorithmSlug($lenderSelected)->slug ?? null))) {
            return null;
        }

        $config = config('nodifi-api-service-init-data');

        if ($this->isIndividual()) {
            return data_get($config, "term_group.{$lender}.individual") ?: data_get($config, "term_group.{$lender}.default");
        }

        if (ApplicationType::tryFrom($this->application->calculation->application_type)->isConsumerJoint()) {
            return data_get($config, "term_group.{$lender}.joint") ?: data_get($config, "term_group.{$lender}.default");
        }

        return data_get($config, "term_group.{$lender}.default");
    }

    private function isIndividual(): bool
    {
        return in_array($this->application->calculation->application_type,
                    [
                        ApplicationType::consumerIndividual()->value,
                        ApplicationType::consumerIndividualNonBorrowingSpouse()->value,
                    ]);
    }

    private function statusesExist(Flow $flow, ?string $entityType = null, ?int $entityId = null): bool
    {
        if ($flow) {
            $flowStatus = $this->application->flowStatuses
                ->when($entityType && $entityId, function (Collection $collection) use ($entityType, $entityId) {
                    return $collection->filter(function (FlowStatus $status) use ($entityType, $entityId) {
                        return $status->entity_type === $entityType
                            && $status->entity_id === $entityId;
                    });
                })
                ->first(fn (FlowStatus $status) => $status->flow_id === $flow->getKey());

            if ($flowStatus) {
                return $this->application->stepStatuses->contains('flow_status_id', $flowStatus->id);
            }
        }

        return false;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return array
     */
    private function validateApp()
    {
        if (! isset($this->application) || empty($this->application->id)) {
            return [
                'type'    => 'init-flow',
                'output'  => null,
                'message' => 'Application not found',
            ];
        }

        if (! $this->isAppAccessible()) {
            abort(403, 'Forbidden Access.');
        }
    }

    private function isAppAccessible(): bool
    {
        return $this->application->accessible($this->allowedActions[0]);
    }

    /**
     * This will get the app owner information.
     */
    private function getUserInfo(): array
    {
        if (! $this->application->owner) {
            return [];
        }

        return [
            'user-setting' => [
                'data' => [
                    'type' => $this->getRelationshipType(get_class($this->application->owner->userSetting)),
                    'id'   => $this->application->owner->userSetting->id,
                ],
            ],
            'roles' => $this->application->owner->roles->map(fn (Role $role) => [
                'type' => $role->type,
                'id'   => $role->id,
            ])->toArray(),
            'groups' => $this->application->owner->groups->map(fn (Group $group) => [
                'type' => $group->type,
                'id'   => $group->id,
            ])->toArray(),
        ];
    }

    /**
     * This will get relationship date for the model.
     */
    private function getModelRelationship($resourceModel, $resourceName)
    {
        $resourceRelationships = Resources::getRelatedAliases($resourceName);
        $resourceModel->load(...array_values($resourceRelationships));

        foreach ($resourceRelationships as $relationship) {
            if (blank($resourceModel->{$relationship})) {
                continue;
            }

            if ($relationship === Str::plural($relationship)) {
                $data = [[
                    'type' => $this->getRelationshipType(get_class($resourceModel->{$relationship}->first())),
                    'id' => $resourceModel->{$relationship}->first()->id,
                ]];
            } else {
                $data = [
                    'type' => $this->getRelationshipType(get_class($resourceModel->{$relationship})),
                    'id' => $resourceModel->{$relationship}->id,
                ];
            }

            $result[] = [
                "$relationship" => [
                    'data' => $data,
                ],
            ];
        }

        return $result;
    }

    private function getExecutionTime($returnResult = false)
    {
        if (! $returnResult) {
            $this->logTime = microtime(true);

            return;
        }

        $time_end = microtime(true);

        return round(($time_end - $this->logTime), 4);
    }
}
