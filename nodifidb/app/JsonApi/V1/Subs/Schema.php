<?php

namespace App\JsonApi\V1\Subs;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\Auth;

class Schema extends BaseSchema
{
    protected $resourceType = 'subs';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
        ]);
    }
}
