<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Arr;

class Schema extends BaseSchema
{
    protected $resourceType = 'people';

    public function getAttributes($resource)
    {
        return Arr::except(parent::getAttributes($resource), [
            'is-sole-trader',
            'abn',
            'abn-registration-date',
            'gst-registration-date',
            'anzsic-code',
        ]);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'kind' => [],
            'parent-parts' => [],
            'incomes' => [],
            'assets' => [],
            'liabilities' => [],
            'expenses' => [],
            'occupancies' => [],
            'validations' => 'exclude',
            'commitments' => 'exclude',
            'flow-statuses' => [],
        ]);
    }
}
