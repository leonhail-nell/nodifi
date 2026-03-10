<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Users\GetAccessibleUsers;
use App\Data\UserListData;
use App\Http\Requests\Api\Applications\GetAvailableOwnersRequest;
use App\Models\Application\Application;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetAvailableOwnersController
{
    public function __invoke(
        GetAvailableOwnersRequest $request,
        Application $application,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return UserListData::collect($getAccessibleUsers->__invoke(
            user: $request->authenticatedUser(),
            canOwnApplications: true,
            nameFilter: $request->input('filter'),
            groupId: $application->group_id,
            page: $request->page(),
            perPage: $request->rowsPerPage(20),
        ), PaginatedDataCollection::class);
    }
}
