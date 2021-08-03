<?php

namespace App\JsonApi\V1\Kinds;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\URL;

class Schema extends BaseSchema
{
    protected $resourceType = 'kinds';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'loans'       => 'exclude',
            'people'      => 'exclude',
            'businesses'  => 'exclude',
            'purchases'   => 'exclude',
            'assets'      => 'exclude',
            'liabilities' => 'exclude',
            'incomes'     => 'exclude',
            'expenses'    => 'exclude',
            'references'  => 'exclude',
            'parts'       => 'exclude',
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
