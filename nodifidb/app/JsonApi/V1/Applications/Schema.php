<?php

namespace App\JsonApi\V1\Applications;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\Auth;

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
            'creator'     => array(),
            'users' => [
                self::DATA => function () use ($resource) {
                    $users = Resources::filterToLevel('users', $resource->users());
                    return $users ? $users->get() : [];
                },
            ],
            'flow-statuses' => array(),
            'step-statuses' => array(),
            'parts'         => array(),
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
            'quote' => [
                self::DATA => function () use ($resource) {
                    return $resource->quote()->first();
                },
            ],
            'mapping-results' => [
                self::DATA => function () use ($resource) {
                    return $resource->mappingResults()->get();
                },
            ],
            'file-notes' => array(),
        ]);
    }
}
