<?php

namespace App\Nodifi\Services;

use App\Models\Application\Group;
use App\Nodifi\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class InitPageService extends Service
{
    protected $name = 'init-page';

    protected function shouldRunService(): bool
    {
        return strtolower($this->data('data.type')) === $this->name;
    }

    protected function runService()
    {
        if (empty($this->data('data'))) {
            $this->responseStatus = 400;
            $this->responseData = ['message' => 'Invalid request'];

            return;
        }

        if ($this->shouldRunService()) {
            $this->responseData['data'] = [
                'type' => $this->name,
                'output' => $this->initPage(),
            ];
        }
    }

    private function initPage(): array
    {
        auth()->user()->load('roles', 'userSetting', 'groups');

        return collect($this->requiredResources())
            ->mapWithKeys(fn ($resource) => $this->prepareField($resource))
            ->toArray();
    }

    private function prepareField(array $field): array
    {
        $resource = data_get($field, 'data');
        $resourceName = data_get($field, 'resource');
        $exceptFields = data_get($field, 'excludes', []);
        $customType = data_get($field, 'customType');

        $response = null;

        if ($resource instanceof Model) {
            $response = $this->attributesToFields($resource, $exceptFields, $resourceName, $customType);
        } elseif ($resource instanceof Collection) {
            $response = [
                'type' => $customType ?: $resourceName,
                'data' => $resource->map(fn ($resource) => $this->attributesToFields(
                    $resource,
                    $exceptFields,
                    $resourceName,
                    $customType
                ))->toArray(),
            ];
        }

        return [$resourceName => $response];
    }

    /**
     * This will just prepare the data to needed format.
     */
    private function attributesToFields(
        Model $resource,
        array $exceptFields = [],
        ?string $resourceType = null,
        ?string $customType = null,
    ): array {
        if (! $resource) {
            return [];
        }

        return [
            'type' => $customType ?: $resourceType,
            'id' => (string) $resource->id ?? null,
            'attributes' => collect($resource->getAttributes())
                ->except(array_merge($exceptFields, ['id']))
                ->transform(fn ($_, $key) => is_null($resource->getRawOriginal($key))
                    ? null
                    : $resource->getAttribute($key)
                )
                ->kebabKeys()
                ->toArray(),
        ];
    }

    private function requiredResources(): array
    {
        return [
            [
                'data' => auth()->user(),
                'resource' => 'user',
                'customType' => 'users',
                'excludes' => [
                    'name',
                    'password',
                    'created_at',
                    'updated_at',
                    'remember_token',
                    'two_factor_secret',
                    'two_factor_recovery_codes',
                    'two_factor_notification_code',
                    'two_factor_notification_code_expires_at',
                    'contractor_abn',
                    'broker_manager',
                    'birthday',
                    'is_invited_applicant',
                    'platform',
                    'nodificrm_id',
                    'individual_id',
                ],
            ],
            [
                'data' => auth()->user()->roles,
                'resource' => 'user-roles',
                'customType' => 'roles',
                'excludes' => [],
            ],
            [
                'data' => auth()->user()->userSetting,
                'resource' => 'user-settings',
                'excludes' => [
                    'settingable_id',
                    'settingable_type',
                    'created_at',
                    'updated_at',
                    'can_use_application_forms',
                    'can_execute_referral_hub_agreement',
                    'can_impersonate_users',
                    'introducer',
                    'introducer_support',
                    'introducer_email',
                    'introducer_phone',
                    'can_use_document_data_via_mycrm',
                    'api_rate_limit',
                ],
            ],
            [
                'data' => auth()->user()->groups,
                'resource' => 'user-groups',
                'customType' => 'groups',
                'excludes' => [
                    'sms_from_name',
                    'original_tenant_id',
                    'created_at',
                    'updated_at',
                    'enterprise_id',
                    'legal_name',
                    'abn',
                    'phone',
                    'email',
                    'postcode',
                    'platform',
                    'account_name',
                    'bsb_number',
                    'account_number',
                    'service_plan_code',
                    'service_plan_name',
                    'broker_type',
                    'credit_license_source',
                    'review_link',
                    'destination_group_id',
                    'active',
                    'nodificrm_id',
                    'aggregator_upfront_split',
                ],
            ],
            [
                'data' => $groups = Group::all(),
                'resource' => 'groups',
                'excludes' => [
                    'sms_from_name',
                    'original_tenant_id',
                    'created_at',
                    'updated_at',
                    'enterprise_id',
                    'legal_name',
                    'abn',
                    'phone',
                    'email',
                    'postcode',
                    'platform',
                    'account_name',
                    'bsb_number',
                    'account_number',
                    'service_plan_code',
                    'service_plan_name',
                    'broker_type',
                    'credit_license_source',
                    'review_link',
                    'destination_group_id',
                    'active',
                    'nodificrm_id',
                    'aggregator_upfront_split',
                ],
            ],
            [
                'data' => $groups->firstWhere('slug', getCurrentTenantSubDomain())->activeTheme ?? [],
                'resource' => 'active-theme',
                'customType' => 'themes',
                'excludes' => [
                    'created_at',
                    'updated_at',
                    'service_plan_code',
                    'service_plan_name',
                ],
            ],
        ];
    }
}
