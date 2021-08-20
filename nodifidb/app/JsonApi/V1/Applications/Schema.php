<?php

namespace App\JsonApi\V1\Applications;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'applications';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        $usersCount = $resource->users()->count();
        $users = Resources::filterToLevel('users', $resource->users());
        $authFiltered = $usersCount !== 0 ? $users->count() < $usersCount : false;

        $usersData = [
            self::DATA => $users->get()
        ];

        if ($authFiltered) {
            $usersData[self::META] = function () {
                return [
                    "data-filtered-by-auth" => "1",
                ];
            };
        }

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
            'users'         => 'exclude',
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
        ]);
    }
}
