<?php

namespace App\JsonApi\V1\Kinds;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\URL;

class Schema extends BaseSchema
{
    protected $resourceType = 'kinds';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        $metaData = [
            'excluded_related_message' => $this->getMessage('excluded-related')
        ];

        return [
            'loans' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'people' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'businesses' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'purchases' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'assets' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'leads' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'liabilities' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'incomes' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'expenses' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'references' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'parts' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'children' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::DATA => function () use ($resource) {
                    return $resource->children;
                },
            ],
            'parent' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::DATA => function () use ($resource) {
                    return $resource->parent;
                },
            ],
        ];
    }
}
