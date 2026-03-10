<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\GetApplicableOrganisationsRequest;
use App\Data\ApplicableEntityData;
use App\Models\Crm\Organisation;
use Spatie\LaravelData\PaginatedDataCollection;

class GetApplicableOrganisationsController
{
    public function __invoke(
        Organisation $organisation,
        GetApplicableOrganisationsRequest $request,
    ) {
        return ApplicableEntityData::collect($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->organisations()
            ->notArchived()
            ->where('id', '!=', $organisation->id)
            ->when(
                $request->input('entityName'),
                fn ($query) => $query->defaultFilter($request->input('entityName'))
            )
            ->when(
                $request->input('entityType'),
                fn ($query) => $query->where('kind_id', $request->input('entityType'))
            )
            ->when(
                $request->input('abn'),
                fn ($query) => $query->whereRaw('LOWER(abn) LIKE ?', [$request->input('abn').'%'])
            )
            ->when(
                $request->input('acn'),
                fn ($query) => $query->whereRaw('LOWER(acn) LIKE ?', [$request->input('acn').'%'])
            )
            ->when(
                $request->input('trustType'),
                fn ($query) => $query->where('trust_type', $request->input('trustType'))
            )
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
