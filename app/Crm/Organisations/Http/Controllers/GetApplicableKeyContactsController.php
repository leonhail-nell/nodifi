<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\GetApplicableKeyContactsRequest;
use App\Data\ApplicableEntityData;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Spatie\LaravelData\PaginatedDataCollection;

class GetApplicableKeyContactsController
{
    public function __invoke(
        Organisation $organisation,
        GetApplicableKeyContactsRequest $request,
    ) {
        $existingKeyContactIds = $organisation
            ->childParts()
            ->where('child_partable_type', 'individuals')
            ->where('kind_id', Kinds\Part::keyContact())
            ->with('child')
            ->get()
            ->pluck('child.id')
            ->filter();

        return ApplicableEntityData::collect($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->individuals()
            ->whereNotIn('id', $existingKeyContactIds)
            ->when(
                $request->has('filter'),
                fn ($query) => $query->defaultFilter($request->input('filter'))
            )
            ->orderBy('first_name')
            ->orderBy('middle_name')
            ->orderBy('last_name')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
