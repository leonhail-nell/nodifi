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
        return [
            'users' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->users;
                },
            ],

            'applications' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $this->filterApplications($resource);
                },
            ],

            // 'creator' => [
            //     self::SHOW_SELF => true,
            //     self::SHOW_RELATED => true,
            //     self::DATA => function () use ($resource) {
            //         return $resource->creator;
            //     },
            // ],

            'themes' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->themes;
                },
            ],

            'active-theme' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->activeTheme;
                },
            ],
        ];
    }

    private function filterApplications($resource)
    {
        $appIds = [];

        $myApps = Resources::getModel('applications')->myApps();
        $appIds = $myApps->pluck('id')->toArray();

        return $resource->applications()->whereIn('applications.id', $appIds)->get();
    }
}
