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
        $messages = $this->getMessages();

        return $this->formatRelationships([
            'users' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],

            'applications' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],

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

            'organisation' => [
                self::DATA => function () use ($resource) {
                    return $resource->organisation;
                },
            ],
        ]);
    }
}
