<?php

namespace App\JsonApi\V1\Kinds;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\URL;

class Schema extends BaseSchema
{
    protected $resourceType = 'kinds';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        $messages = $this->getMessages();

        return $this->formatRelationships([
            'loans' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'people' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'businesses' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'purchases' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'assets' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'liabilities' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'incomes' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'expenses' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'references' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
            ],
            'parts' => [
                self::META => function () use ($resource, $messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                },
                self::SHOW_RELATED => true,
                self::SHOW_SELF => true,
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
