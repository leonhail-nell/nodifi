<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'applications';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'addresses'   => [],
            'assets'      => [],
            'bid'         => [],
            'bid-lenders' => [],
            'box'         => [],
            'businesses'  => [],
            'calculation' => [
                self::DATA => function () use ($resource) {
                    return $resource->calculation()->first();
                },
            ],
            'expenses'    => [],
            'group'       => [],
            'incomes'     => [],
            'leads'       => [],
            'liabilities' => [],
            'loan'        => [],
            'occupancies' => [],
            'people'      => [],
            'purchases'   => [],
            'references'  => [],
            'sub'         => [],
            'owner'       => [],
            'users'       => 'exclude',
            'flow-statuses' => [],
            'step-statuses' => [],
            'parts'         => [],
            'validations' => 'exclude',
            'quote' => [
                self::DATA => function () use ($resource) {
                    return $resource->quote()->first();
                },
            ],
            'mapping-results' => 'exclude',
            'file-notes'      => [],
            'commitments'     => [],
            'lender-subs'   =>  [
                self::DATA => function () use ($resource) {
                    return $resource->lenderSubs()->get();
                },
            ],
            'event-logs'      => 'exclude',
            'assister-submissions' => [],
            'lender-submissions'   =>  [
                self::DATA => function () use ($resource) {
                    return $resource->lenderSubmissions()->get();
                },
            ],
        ]);
    }
}
