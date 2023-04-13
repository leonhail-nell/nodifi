<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TransferApplication\ApplicableGroupsRequest;
use App\Http\Requests\Api\TransferApplication\ApplicableUsersRequest;
use App\Http\Requests\Api\TransferApplication\TransferApplicationRequest;
use App\User;

class TransferApplicationController extends Controller
{
    public function applicableUsers(ApplicableUsersRequest $request)
    {
        return $request
            ->applicableUsers()
            ->map->only(['id', 'username', 'email'])
            ->values();
    }

    public function applicableGroups(ApplicableGroupsRequest $request)
    {
        return $request
            ->applicableGroups(User::find($request->input('owner-id')))
            ->map->only(['id', 'name'])
            ->values();
    }

    public function transfer(TransferApplicationRequest $request)
    {
        $request->application
            ->owner()
            ->associate($request->newOwner);

        $request->application
            ->group()
            ->associate($request->newGroup)
            ->save();

        return [
            'message' => 'Application transferred successfully.',
            'data' => [
                'user-id' => $request->newOwner->getKey(),
                'group-id' => $request->newGroup->getKey(),
                'application-id' => $request->application->id,
                'application-guid' => $request->application->guid,
            ],
        ];
    }
}
