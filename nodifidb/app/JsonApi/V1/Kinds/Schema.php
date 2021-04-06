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

        return $this->formatRelationships([
            'loans' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'people' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'businesses' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'purchases' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'assets' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'liabilities' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'incomes' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'expenses' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'references' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'parts' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'children' => [
                self::DATA => function () use ($resource) {
                    return $resource->children;
                },
            ],
            'parent' => [
                self::DATA => function () use ($resource) {
                    return $resource->parent;
                },
            ],
        ]);
    }
}
