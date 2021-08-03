<?php

namespace App\JsonApi\V1\Groups;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\Auth;

class Schema extends BaseSchema
{
    protected $resourceType = 'groups';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'users'        => 'excluded',
            'applications' => 'excluded',

            // 'creator' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->creator;
            //     },
            // ],

            'themes' => [
                self::DATA => function () use ($resource) {
                    return $resource->themes;
                },
            ],

            'active-theme' => [
                self::DATA => function () use ($resource) {
                    return $resource->activeTheme;
                },
            ],
        ]);
    }
}
