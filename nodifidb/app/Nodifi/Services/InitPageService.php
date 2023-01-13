<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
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
     *
     * @param  \Illuminate\Database\Eloquent\Model  $resource
     */
    private function attributesToFields(
        $resource,
        array $exceptFields = [],
        ?string $resourceType = null,
        ?string $customType = null
    ): array {
        if (! $resource) {
            return [];
        }

        return [
            'type' => $customType ?: $resourceType,
            'id' => (string) $resource->id ?? null,
            'attributes' => collect($resource->getAttributes())
                ->except(array_merge($exceptFields, ['id']))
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
                    'password',
                    'created_at',
                    'updated_at',
                    'remember_token',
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
                ],
            ],
            [
                'data' => auth()->user()->groups,
                'resource' => 'user-groups',
                'customType' => 'groups',
                'excludes' => [
                    'created_at',
                    'updated_at',
                ],
            ],
            [
                'data' => $groups = Resources::getModel('groups')->all(),
                'resource' => 'groups',
                'excludes' => [
                    'created_at',
                    'updated_at',
                ],
            ],
            [
                'data' => $groups->firstWhere('slug', getCurrentTenantSubDomain())->activeTheme ?? [],
                'resource' => 'active-theme',
                'customType' => 'themes',
                'excludes' => [
                    'created_at',
                    'updated_at',
                ],
            ],
        ];
    }
}
