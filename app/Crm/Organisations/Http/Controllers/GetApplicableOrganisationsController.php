<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\ApplicableEntityData;
use App\Crm\Organisations\Http\Requests\GetApplicableOrganisationsRequest;
use App\Models\Crm\Organisation;

class GetApplicableOrganisationsController
{
    public function __invoke(
        Organisation $organisation,
        GetApplicableOrganisationsRequest $request,
    ) {
        return ApplicableEntityData::collection($request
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
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
