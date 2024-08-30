<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Arr;

class Schema extends BaseSchema
{
    protected $resourceType = 'loans';

    public function getAttributes($resource)
    {
        return Arr::except(parent::getAttributes($resource), [
            'actual-lender-rebate',
            'origination-fee-financed',
            'risk-fee-financed',
            'ppsr-fee-financed',
            'other-bank-fees-financed',
            'bank-fees-financed',
        ]);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'kind' => [],
            'child-parts' => [],
            'validations' => 'exclude',
        ]);
    }
}
