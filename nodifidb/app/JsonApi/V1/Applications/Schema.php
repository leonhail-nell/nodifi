<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'applications';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'addresses'   => array(),
            'assets'      => array(),
            'bid'         => array(),
            'bid-lenders' => array(),
            'box'         => array(),
            'businesses'  => array(),
            'calculation' => [
                self::DATA => function () use ($resource) {
                    return $resource->calculation()->first();
                },
            ],
            'expenses'    => array(),
            'group'       => array(),
            'incomes'     => array(),
            'leads'       => array(),
            'liabilities' => array(),
            'loan'        => array(),
            'occupancies' => array(),
            'people'      => array(),
            'purchases'   => array(),
            'references'  => array(),
            'sub'         => array(),
            'owner'       => array(),
            'users'       => 'exclude',
            'flow-statuses' => array(),
            'step-statuses' => array(),
            'parts'         => array(),
            'validations' => 'exclude',
            'quote' => [
                self::DATA => function () use ($resource) {
                    return $resource->quote()->first();
                },
            ],
            'mapping-results' => 'exclude',
            'file-notes'      => array(),
            'aux-people'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxPeople()->get();
                },
            ],
            'commitments'     => array(),
            'aux-incomes'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxIncomes()->get();
                },
            ],
            'aux-loans'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxLoans()->get();
                },
            ],
            'aux-expenses'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxExpenses()->get();
                },
            ],
            'lender-subs'   =>  [
                self::DATA => function () use ($resource) {
                    return $resource->lenderSubs()->get();
                },
            ],
            'event-logs'      => 'exclude'
        ]);
    }
}
