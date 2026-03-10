<?php

declare(strict_types=1);

namespace App\Crm\Http\Controllers;

use App\Actions\Users\GetAccessibleUsers;
use App\Crm\Http\Requests\GetAvailableOwnersRequest;
use App\Data\UserListData;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetAvailableOwnersController
{
    public function __invoke(
        GetAvailableOwnersRequest $request,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return UserListData::collect($getAccessibleUsers->__invoke(
            user: $request->authenticatedUser(),
            canOwnApplications: true,
            nameFilter: $request->input('filter'),
            groupId: $request->authenticatedUser()->defaultGroupOrFail()->id,
            page: $request->page(),
            perPage: $request->rowsPerPage(20),
        ), PaginatedDataCollection::class);
    }
}
