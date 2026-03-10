<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Users\GetAccessibleUsers;
use App\Data\UserListData;
use App\Http\Requests\Api\GetAccessibleUsersRequest;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class AccessibleUsersController
{
    public function __invoke(
        GetAccessibleUsersRequest $request,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return UserListData::collect($getAccessibleUsers->__invoke(
            user: $request->authenticatedUser(),
            canOwnApplications: $request->boolean('canOwnApplications'),
            nameFilter: $request->input('filter'),
            groupId: $request->input('groupId'),
            page: $request->page(),
            perPage: $request->rowsPerPage(20),
        ), PaginatedDataCollection::class);
    }
}
