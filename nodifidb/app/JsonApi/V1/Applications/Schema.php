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

        return $this->formatRelationships([
            'addresses' => [
                self::DATA => function () use ($resource) {
                    return $resource->addresses;
                },
            ],
            'assets' => [
                self::DATA => function () use ($resource) {
                    return $resource->assets;
                },
            ],
            'bid' => [
                self::DATA => function () use ($resource) {
                    return $resource->bid;
                },
            ],
            'bid-lenders' => [
                self::DATA => function () use ($resource) {
                    return $resource->bidLenders;
                },
            ],
            'box' => [
                self::DATA => function () use ($resource) {
                    return $resource->box;
                },
            ],
            'businesses' => [
                self::DATA => function () use ($resource) {
                    return $resource->businesses;
                },
            ],
            'calculation' => [
                self::DATA => function () use ($resource) {
                    return $resource->calculation()->first();
                },
            ],
            'expenses' => [
                self::DATA => function () use ($resource) {
                    return $resource->expenses;
                },
            ],
            'group' => [
                self::DATA => function () use ($resource) {
                    return $resource->group;
                },
            ],
            'incomes' => [
                self::DATA => function () use ($resource) {
                    return $resource->incomes;
                },
            ],
            'leads' => [
                self::DATA => function () use ($resource) {
                    return $resource->leads;
                },
            ],
            'liabilities' => [
                self::DATA => function () use ($resource) {
                    return $resource->liabilities;
                },
            ],
            'loan' => [
                self::DATA => function () use ($resource) {
                    return $resource->loan;
                },
            ],
            'occupancies' => [
                self::DATA => function () use ($resource) {
                    return $resource->occupancies;
                },
            ],
            'people' => [
                self::DATA => function () use ($resource) {
                    return $resource->people;
                },
            ],
            'purchases' => [
                self::DATA => function () use ($resource) {
                    return $resource->purchases;
                },
            ],
            'references' => [
                self::DATA => function () use ($resource) {
                    return $resource->references;
                },
            ],
            'sub' => [
                self::DATA => function () use ($resource) {
                    return $resource->sub;
                },
            ],
            'creator' => [
                self::DATA => function () use ($resource) {
                    return $resource->creator;
                },
            ],
            'users' => $usersData,
            'flow-statuses' => [
                self::DATA => function () use ($resource) {
                    return $resource->flowStatuses;
                },
            ],
            'step-statuses' => [
                self::DATA => function () use ($resource) {
                    return $resource->stepStatuses;
                },
            ],
            'parts' => [
                self::DATA => function () use ($resource) {
                    return $resource->parts;
                },
            ],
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
            'file-notes' => [
                self::DATA => function () use ($resource) {
                    return $resource->fileNotes;
                },
            ],
        ]);
    }
}
