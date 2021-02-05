<?php

namespace App\JsonApi\V1\Kinds;

use App\JsonApi\V1\BaseSchema;
use URL;

class Schema extends BaseSchema
{
    protected $resourceType = 'kinds';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'loans' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'people' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'businesses' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'purchases' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'assets' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'liabilities' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'incomes' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'expenses' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'references' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
                    ]; 
                },
            ],
            'parts' => [
                self::SHOW_SELF => false,
                self::SHOW_RELATED => false,
                self::META => function () use ($resource) {
                    return [
	                    "message" => "Related data has been excluded. Read more here: ".URL::to('/api/docs/v1/relationships#reference-data-operational-data'), 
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
